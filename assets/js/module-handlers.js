(function () {
  const baseHref = document.querySelector('base')?.href || window.location.href;

  function buildApiUrl(entity, id) {
    const url = new URL('backend/api.php', baseHref);
    url.searchParams.set('entity', entity);
    if (typeof id === 'number' && !Number.isNaN(id)) {
      url.searchParams.set('id', String(id));
    }
    return url;
  }

  async function apiRequest(entity, { method = 'GET', id = null, data = null } = {}) {
    const url = buildApiUrl(entity, id);
    const options = { method, headers: {} };
    if (data && ['POST', 'PUT', 'PATCH'].includes(method.toUpperCase())) {
      options.body = JSON.stringify(data);
      options.headers['Content-Type'] = 'application/json';
    }

    const response = await fetch(url, options);
    if (response.status === 204) {
      return null;
    }
    if (!response.ok) {
      let message = `${response.status} ${response.statusText}`;
      try {
        const payload = await response.json();
        if (payload && payload.error) {
          message = payload.error;
        }
      } catch (error) {
        // ignore
      }
      throw new Error(message);
    }
    const text = await response.text();
    return text ? JSON.parse(text) : null;
  }

  function assignNested(target, key, value) {
    const parts = key.match(/[^\[\]]+/g) || [key];
    let ref = target;
    for (let i = 0; i < parts.length - 1; i++) {
      const part = parts[i];
      if (typeof ref[part] !== 'object' || ref[part] === null) {
        ref[part] = {};
      }
      ref = ref[part];
    }
    ref[parts[parts.length - 1]] = value;
  }

  function serializeForm(form) {
    const formData = new FormData(form);
    const data = {};
    formData.forEach((value, key) => {
      const field = form.elements[key] || form.querySelector(`[name="${CSS.escape(key)}"]`);
      let normalized = value;
      if (field) {
        const type = (field.type || '').toLowerCase();
        if (type === 'number' || type === 'range') {
          normalized = value === '' ? null : Number(value);
        } else if (type === 'checkbox') {
          normalized = field.checked;
        } else if (type === 'select-one') {
          if (key.toLowerCase().includes('id') || key === 'category' || key === 'parentId') {
            normalized = value === '' ? null : Number(value);
          }
        }
      }
      if (key.toLowerCase().includes('visible')) {
        normalized = normalized === true || normalized === '1' || normalized === 'on';
      }
      assignNested(data, key, normalized);
    });

    form.querySelectorAll('input[type="checkbox"]').forEach((input) => {
      if (!formData.has(input.name)) {
        assignNested(data, input.name, false);
      }
    });

    return data;
  }

  function flattenObject(obj, prefix = '') {
    let result = {};
    Object.entries(obj || {}).forEach(([key, value]) => {
      const newKey = prefix ? `${prefix}[${key}]` : key;
      if (value && typeof value === 'object' && !Array.isArray(value)) {
        result = { ...result, ...flattenObject(value, newKey) };
      } else {
        result[newKey] = value;
      }
    });
    return result;
  }

  function fillForm(form, data) {
    const flat = flattenObject(data);
    Object.entries(flat).forEach(([key, value]) => {
      const field = form.querySelector(`[name="${CSS.escape(key)}"]`);
      if (!field) return;
      const type = (field.type || '').toLowerCase();
      if (type === 'checkbox') {
        field.checked = Boolean(value);
      } else {
        field.value = value !== null && value !== undefined ? value : '';
      }
    });
  }

  function toggleModal(modalElement, action) {
    if (!modalElement) return;
    if (window.bootstrap && window.bootstrap.Modal) {
      const instance = window.bootstrap.Modal.getOrCreateInstance(modalElement);
      if (action === 'show') {
        instance.show();
      } else {
        instance.hide();
      }
    } else {
      if (action === 'show') {
        modalElement.classList.add('show');
        modalElement.style.display = 'block';
      } else {
        modalElement.classList.remove('show');
        modalElement.style.display = 'none';
      }
    }
  }

  function handleError(error) {
    console.error(error);
    window.alert(error.message || 'Beklenmeyen bir hata oluştu');
  }

  function setupCrud({
    entity,
    formId,
    modalId,
    editSelector,
    deleteSelector,
    transformOutgoing,
    transformIncoming,
    onSuccess,
    confirmMessage = 'Bu kaydı silmek istediğinize emin misiniz?'
  }) {
    const form = document.getElementById(formId);
    if (!form) return;

    const modalElement = modalId ? document.getElementById(modalId) : null;
    if (modalElement && window.bootstrap && window.bootstrap.Modal) {
      modalElement.addEventListener('hidden.bs.modal', () => {
        form.reset();
        const idField = form.querySelector('[name="id"]');
        if (idField) {
          idField.value = '';
        }
      });
    }

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      try {
        let payload = serializeForm(form);
        if (typeof transformOutgoing === 'function') {
          payload = transformOutgoing(payload);
        }
        const id = payload.id !== undefined && payload.id !== null && payload.id !== ''
          ? Number(payload.id)
          : null;
        if (id !== null) {
          delete payload.id;
        }
        await apiRequest(entity, {
          method: id ? 'PUT' : 'POST',
          id,
          data: payload
        });
        if (modalElement) {
          toggleModal(modalElement, 'hide');
        }
        if (typeof onSuccess === 'function') {
          onSuccess();
        } else {
          window.location.reload();
        }
      } catch (error) {
        handleError(error);
      }
    });

    if (editSelector) {
      document.querySelectorAll(editSelector).forEach((button) => {
        button.addEventListener('click', async () => {
          const id = Number(button.dataset.id);
          if (!id) return;
          try {
            const item = await apiRequest(entity, { id });
            const incoming = typeof transformIncoming === 'function' ? transformIncoming(item) : item;
            fillForm(form, incoming);
            const idField = form.querySelector('[name="id"]');
            if (idField) {
              idField.value = item.id;
            }
            if (modalElement) {
              toggleModal(modalElement, 'show');
            }
          } catch (error) {
            handleError(error);
          }
        });
      });
    }

    if (deleteSelector) {
      document.querySelectorAll(deleteSelector).forEach((button) => {
        button.addEventListener('click', async () => {
          const id = Number(button.dataset.id);
          if (!id) return;
          if (!window.confirm(confirmMessage)) return;
          try {
            await apiRequest(entity, { method: 'DELETE', id });
            if (typeof onSuccess === 'function') {
              onSuccess();
            } else {
              window.location.reload();
            }
          } catch (error) {
            handleError(error);
          }
        });
      });
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    setupCrud({
      entity: 'sliders',
      formId: 'sliderForm',
      modalId: 'sliderModal',
      editSelector: '.slider-edit',
      deleteSelector: '.slider-delete'
    });

    setupCrud({
      entity: 'announcements',
      formId: 'announcementForm',
      modalId: 'announcementModal',
      editSelector: '.announcement-edit',
      deleteSelector: '.announcement-delete'
    });

    setupCrud({
      entity: 'news',
      formId: 'newsForm',
      modalId: 'newsModal',
      editSelector: '.news-edit',
      deleteSelector: '.news-delete'
    });

    setupCrud({
      entity: 'services',
      formId: 'serviceForm',
      modalId: 'serviceModal',
      editSelector: '.service-edit',
      deleteSelector: '.service-delete'
    });

    setupCrud({
      entity: 'payments',
      formId: 'paymentForm',
      modalId: 'paymentModal',
      editSelector: '.payment-edit',
      deleteSelector: '.payment-delete',
      transformOutgoing: (payload) => {
        if (payload.amount !== null && payload.amount !== undefined) {
          payload.amount = Number(payload.amount);
        }
        return payload;
      }
    });

    setupCrud({
      entity: 'referenceCategories',
      formId: 'referenceCategoryForm',
      modalId: 'referenceCategoryModal',
      editSelector: '.reference-category-edit',
      deleteSelector: '.reference-category-delete'
    });

    setupCrud({
      entity: 'references',
      formId: 'referenceForm',
      modalId: 'referenceModal',
      editSelector: '.reference-edit',
      deleteSelector: '.reference-delete'
    });

    setupCrud({
      entity: 'seoTasks',
      formId: 'seoTaskForm',
      modalId: 'seoTaskModal',
      editSelector: '.seo-task-edit',
      deleteSelector: '.seo-task-delete'
    });

    setupCrud({
      entity: 'menus',
      formId: 'menuForm',
      modalId: null,
      editSelector: '.menu-edit',
      deleteSelector: '.menu-delete',
      transformOutgoing: (payload) => {
        if (payload.parentId === '' || payload.parentId === null) {
          payload.parentId = null;
        } else if (payload.parentId !== undefined) {
          payload.parentId = Number(payload.parentId);
        }
        if (payload.order !== null && payload.order !== undefined && payload.order !== '') {
          payload.order = Number(payload.order);
        } else {
          delete payload.order;
        }
        return payload;
      },
      transformIncoming: (payload) => ({
        ...payload,
        parentId: payload.parentId ?? ''
      })
    });

    const menuReset = document.getElementById('menuReset');
    if (menuReset) {
      menuReset.addEventListener('click', () => {
        const idField = document.getElementById('menu_id');
        if (idField) {
          idField.value = '';
        }
      });
    }

    setupCrud({
      entity: 'productCategories',
      formId: 'productCategoryForm',
      modalId: 'productCategoryModal',
      editSelector: '.product-category-edit',
      deleteSelector: '.product-category-delete',
      transformIncoming: (payload) => ({
        ...payload,
        visible: Boolean(payload.visible)
      }),
      transformOutgoing: (payload) => ({
        ...payload,
        visible: Boolean(payload.visible)
      })
    });

    setupCrud({
      entity: 'timers',
      formId: 'timerForm',
      modalId: 'timerModal',
      editSelector: '.timer-edit',
      deleteSelector: '.timer-delete'
    });

    setupCrud({
      entity: 'documents',
      formId: 'documentForm',
      modalId: 'documentModal',
      editSelector: '.document-edit',
      deleteSelector: '.document-delete'
    });

    const loginSettingsForm = document.getElementById('loginSettingsForm');
    if (loginSettingsForm) {
      const previewTitle = document.getElementById('previewTitle');
      const previewSubtitle = document.getElementById('previewSubtitle');
      const previewCta = document.getElementById('previewCta');
      const previewBackground = document.getElementById('previewBackground');
      const loginTitleInput = loginSettingsForm.querySelector('#login_welcome_title');
      const loginSubtitleInput = loginSettingsForm.querySelector('#login_welcome_subtitle');
      const loginCtaTextInput = loginSettingsForm.querySelector('#login_cta_text');
      const loginCtaUrlInput = loginSettingsForm.querySelector('#login_cta_url');
      const loginBackgroundSelect = loginSettingsForm.querySelector('#login_background_type');

      const updatePreview = () => {
        if (previewTitle && loginTitleInput) {
          previewTitle.textContent = loginTitleInput.value;
        }
        if (previewSubtitle && loginSubtitleInput) {
          previewSubtitle.textContent = loginSubtitleInput.value;
        }
        if (previewCta && loginCtaTextInput) {
          previewCta.textContent = loginCtaTextInput.value;
          previewCta.setAttribute('href', loginCtaUrlInput?.value || '#');
        }
        if (previewBackground && loginBackgroundSelect) {
          previewBackground.textContent = loginBackgroundSelect.value;
        }
      };

      loginSettingsForm.querySelectorAll('input, textarea, select').forEach((input) => {
        input.addEventListener('input', updatePreview);
        input.addEventListener('change', updatePreview);
      });

      loginSettingsForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        try {
          const payload = serializeForm(loginSettingsForm);
          await apiRequest('loginSettings', { method: 'PUT', data: payload });
          window.alert('Ayarlar kaydedildi');
        } catch (error) {
          handleError(error);
        }
      });
    }

    const themeForm = document.getElementById('themeForm');
    if (themeForm) {
      const primaryPreview = document.getElementById('primaryPreview');
      const secondaryPreview = document.getElementById('secondaryPreview');
      const activeThemePreview = document.getElementById('activeThemePreview');

      themeForm.addEventListener('input', (event) => {
        if (event.target.matches('#theme_primary') && primaryPreview) {
          primaryPreview.style.background = event.target.value;
        }
        if (event.target.matches('#theme_secondary') && secondaryPreview) {
          secondaryPreview.style.background = event.target.value;
        }
        if (event.target.matches('#theme_active') && activeThemePreview) {
          activeThemePreview.textContent = event.target.value.charAt(0).toUpperCase() + event.target.value.slice(1);
        }
      });

      themeForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        try {
          const payload = serializeForm(themeForm);
          await apiRequest('themeOptions', { method: 'PUT', data: payload });
          window.alert('Tema ayarları kaydedildi');
        } catch (error) {
          handleError(error);
        }
      });
    }

    const visitorChartElement = document.getElementById('visitorChart');
    if (visitorChartElement) {
      let chartInstance = null;
      const totalVisitors = document.getElementById('totalVisitors');
      const avgSession = document.getElementById('avgSession');
      const bounceRate = document.getElementById('bounceRate');
      const refreshButton = document.getElementById('refreshAnalytics');

      const renderChart = async () => {
        try {
          const analytics = await apiRequest('visitorAnalytics');
          if (totalVisitors) {
            totalVisitors.textContent = Number(analytics.summary.totalVisitors).toLocaleString('tr-TR');
          }
          if (avgSession) {
            avgSession.textContent = analytics.summary.averageSession;
          }
          if (bounceRate) {
            bounceRate.textContent = `${analytics.summary.bounceRate}%`;
          }
          const categories = analytics.daily.map((item) => item.date);
          const series = analytics.daily.map((item) => item.visitors);
          const options = {
            chart: {
              type: 'area',
              height: 300,
              toolbar: { show: false }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            xaxis: { categories },
            series: [{ name: 'Ziyaretçi', data: series }],
            colors: ['#696cff'],
            fill: {
              type: 'gradient',
              gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0.1,
                stops: [0, 90, 100]
              }
            }
          };
          if (chartInstance) {
            chartInstance.updateOptions({ xaxis: options.xaxis });
            chartInstance.updateSeries(options.series);
          } else if (window.ApexCharts) {
            chartInstance = new window.ApexCharts(visitorChartElement, options);
            chartInstance.render();
          }
        } catch (error) {
          handleError(error);
        }
      };

      if (refreshButton) {
        refreshButton.addEventListener('click', renderChart);
      }
      renderChart();
    }
  });
})();
