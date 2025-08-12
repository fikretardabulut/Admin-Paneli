const ckConfig = {
    height: 200,
    language: 'tr',
    versionCheck: false,
    allowedContent: true,
    toolbar: [
        { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'TextColor', 'RemoveFormat'] },
        { name: 'paragraph', items: ['BulletedList', 'NumberedList', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight'] },
        { name: 'insert', items: ['Link', 'Image'] },
        { name: 'tools', items: ['Maximize'] },
        { name: 'document', items: ['Source'] }
    ]
};

// Birden fazla editörü aynı config ile başlatma
['editor1', 'editor2', 'editor3', 'editor4', 'editor5', 'editor6', 'packageInfo', 'footerInfo', 'footerTopInfo'].forEach(id => {
    CKEDITOR.replace(id, ckConfig);
});