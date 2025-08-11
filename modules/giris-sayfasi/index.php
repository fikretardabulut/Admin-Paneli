<?php
$page_title = "Giriş Yap";
$route = "login";
ob_start();
?>

<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <div class="card">
                <div class="card-body">
                    <div class="app-brand justify-content-center">
                        <a href="https://catenasoft.com" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo">
                                <img src="assets/img/catenasoft-logo.svg" alt="CatenaSoft - Internet Hizmetleri">
                            </span>
                        </a>
                    </div>
                    <form id="formAuthentication" class="mb-3" action="kontrol-paneli" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Kullanıcı Adı veya E-Posta</label>
                            <input type="text" class="form-control" id="email" name="email-username"
                                placeholder="Kullanıcı Adı veya E-Posta" autofocus />
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <label class="form-label" for="password">Şifre</label>
                                <a href="reset-password">
                                    <small>Şifremi Unuttum</small>
                                </a>
                            </div>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control" name="password"
                                    placeholder="***************" aria-describedby="password" />
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember-me" />
                                <label class="form-check-label" for="remember-me"> Beni Hatırla </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-primary d-grid w-100" type="submit">Giriş Yap</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>