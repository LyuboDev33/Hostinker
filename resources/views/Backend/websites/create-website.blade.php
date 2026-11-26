
<x-backend>

<div class="domain-setup">

    <main class="domain-setup__main">

        <div class="domain-setup__container">

            <div class="domain-setup__heading">
                <span class="domain-setup__step">СТЪПКА 1 ОТ 3</span>

                <h1>Кой домейн искате да използвате?</h1>

                <p>
                    Изберете домейн, който да свържете с вашия уебсайт.
                    Можете да използвате домейн, който вече притежавате.
                </p>
            </div>

            <div class="domain-setup__browser">

                <div class="domain-setup__browser-header">

                    <div class="domain-setup__browser-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <div class="domain-setup__browser-address">

                        <i class="fa-solid fa-lock"></i>

                        <select id="domain" name="domain" required>
                            <option value="" selected disabled>
                                Изберете домейн
                            </option>

                            <option value="example.com">example.com</option>
                            <option value="mywebsite.bg">mywebsite.bg</option>
                            <option value="mybusiness.eu">mybusiness.eu</option>
                        </select>

                        <i class="fa-solid fa-chevron-down"></i>

                    </div>

                </div>

                <div class="domain-setup__browser-body">

                    <div class="domain-setup__preview">

                        <div class="domain-setup__preview-line"></div>

                        <div class="domain-setup__preview-hero">

                            <div class="domain-setup__preview-hero-content">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <div class="domain-setup__preview-hero-image">
                                <i class="fa-regular fa-image"></i>
                            </div>

                        </div>

                        <div class="domain-setup__preview-text">
                            <span></span>
                            <span></span>
                        </div>

                        <div class="domain-setup__preview-cards">
                            <div></div>
                            <div></div>
                            <div></div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <footer class="domain-setup__footer">

        <div class="domain-setup__footer-inner">

            <a href="#" class="domain-setup__back">
                <i class="fa-solid fa-arrow-left"></i>
                Назад
            </a>

            <div class="domain-setup__footer-actions">

                <a href="#" class="domain-setup__skip">
                    Използвай временен домейн
                </a>

                <button type="button" class="domain-setup__next">
                    Напред
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </div>

        </div>

    </footer>

</div>

</x-backend>

<style>
    /* ==========================================
   Domain Setup — Hosting Onboarding
========================================== */

.domain-setup {
    --setup-primary: var(--tg-theme-secondary, #6F56DA);
    --setup-primary-dark: var(--tg-color-blue-default, #644DC5);
    --setup-heading: var(--tg-heading-color, #131415);
    --setup-text: var(--tg-body-color, #404248);
    --setup-muted: #85818e;
    --setup-border: #e9e6ef;
    --setup-surface: #f8f7fa;

    min-height: 100vh;
    background: #fff;
    color: var(--setup-text);
    font-family: var(--tg-body-font-family, "Montserrat Alternates", sans-serif);
}

.domain-setup *,
.domain-setup *::before,
.domain-setup *::after {
    box-sizing: border-box;
}

/* Main content */

.domain-setup__main {
    min-height: calc(100vh - 100px);
    padding: 54px 24px 90px;
}

.domain-setup__container {
    width: 100%;
    max-width: 1110px;
    margin: 0 auto;
}

/* Heading */

.domain-setup__heading {
    max-width: 650px;
    margin: 0 auto 34px;
    text-align: center;
}

.domain-setup__step {
    display: inline-block;
    margin-bottom: 16px;
    color: var(--setup-primary);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.8px;
}

.domain-setup__heading h1 {
    max-width: 620px;
    margin: 0 auto 15px;
    color: var(--setup-heading);
    font-size: 36px;
    font-weight: 600;
    line-height: 1.3;
    letter-spacing: -1.2px;
}

.domain-setup__heading p {
    max-width: 610px;
    margin: 0 auto;
    color: #77727f;
    font-size: 15px;
    line-height: 1.85;
}

/* Notice */

.domain-setup__notice {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 32px;
    padding: 19px 22px;
    border: 1px solid #eeeafd;
    border-radius: 14px;
    background: #f3f0ff;
}

.domain-setup__notice-content {
    display: flex;
    align-items: center;
    gap: 15px;
}

.domain-setup__notice-content > i {
    color: var(--setup-primary);
    font-size: 23px;
}

.domain-setup__notice-content div {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.domain-setup__notice-content strong {
    color: #282334;
    font-size: 13px;
    font-weight: 700;
}

.domain-setup__notice-content span {
    color: #777080;
    font-size: 12px;
}

.domain-setup__notice-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--setup-primary);
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

/* Browser mockup */

.domain-setup__browser {
    overflow: hidden;
    border: 1px solid var(--setup-border);
    border-radius: 28px;
    background: #fff;
    box-shadow: 0 20px 50px rgba(27, 20, 45, 0.08);
}

.domain-setup__browser-header {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 24px;
    border-bottom: 1px solid var(--setup-border);
    background: #f8f7fa;
}

.domain-setup__browser-dots {
    display: flex;
    gap: 8px;
    flex-shrink: 0;
}

.domain-setup__browser-dots span {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #c8c5ce;
}

.domain-setup__browser-address {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    max-width: 900px;
    height: 36px;
    padding: 0 15px;
    border: 1px solid #ded9e5;
    border-radius: 11px;
    background: #fff;
    color: #88828f;
    font-size: 12px;
}

.domain-setup__browser-address i {
    font-size: 12px;
}

.domain-setup__browser-body {
    padding: 32px;
}

/* Domain selection */

.domain-setup__select-heading {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 26px;
}

.domain-setup__select-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 13px;
    background: #f0ebff;
    color: var(--setup-primary);
    font-size: 21px;
}

.domain-setup__select-heading h3 {
    margin: 0 0 5px;
    color: var(--setup-heading);
    font-size: 17px;
    font-weight: 700;
}

.domain-setup__select-heading p {
    margin: 0;
    color: #88828f;
    font-size: 12px;
}

.domain-setup__field {
    margin-bottom: 35px;
}

.domain-setup__field label {
    display: block;
    margin-bottom: 10px;
    color: #292530;
    font-size: 13px;
    font-weight: 600;
}

.domain-setup__select-wrap {
    position: relative;
    display: flex;
    align-items: center;
}

.domain-setup__select-wrap > i:first-child {
    position: absolute;
    left: 19px;
    z-index: 1;
    color: var(--setup-primary);
    font-size: 17px;
    pointer-events: none;
}

.domain-setup__select-wrap > i:last-child {
    position: absolute;
    right: 20px;
    color: #827b8d;
    font-size: 12px;
    pointer-events: none;
}

.domain-setup__select-wrap select {
    width: 100%;
    height: 58px;
    padding: 0 50px;
    appearance: none;
    -webkit-appearance: none;
    border: 1px solid #ddd8e6;
    border-radius: 12px;
    background: #fff;
    color: #332c3e;
    font-family: inherit;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.domain-setup__select-wrap select:hover {
    border-color: #b6a7e6;
}

.domain-setup__select-wrap select:focus {
    outline: none;
    border-color: var(--setup-primary);
    box-shadow: 0 0 0 4px rgba(111, 86, 218, 0.1);
}

.domain-setup__field small {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-top: 11px;
    color: #8b8591;
    font-size: 11px;
    line-height: 1.5;
}

.domain-setup__field small i {
    color: var(--setup-primary);
}

/* Website preview */

.domain-setup__preview {
    padding-top: 22px;
    border-top: 1px solid #f0edf3;
}

.domain-setup__preview-line {
    width: 100%;
    height: 11px;
    margin-bottom: 20px;
    border-radius: 20px;
    background: #f4f2f6;
}

.domain-setup__preview-hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    min-height: 130px;
    padding: 24px 30px;
    border-radius: 20px;
    background: #f5f3f7;
}

.domain-setup__preview-hero-content {
    display: flex;
    flex-direction: column;
    gap: 12px;
    width: 55%;
}

.domain-setup__preview-hero-content span {
    height: 11px;
    border-radius: 10px;
    background: #e5e1e9;
}

.domain-setup__preview-hero-content span:nth-child(1) {
    width: 45%;
}

.domain-setup__preview-hero-content span:nth-child(2) {
    width: 90%;
}

.domain-setup__preview-hero-content span:nth-child(3) {
    width: 70%;
}

.domain-setup__preview-hero-image {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 120px;
    height: 85px;
    border-radius: 14px;
    background: #eae5f1;
    color: #c2b7d1;
    font-size: 30px;
}

.domain-setup__preview-text {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin: 22px 0;
}

.domain-setup__preview-text span {
    height: 8px;
    border-radius: 10px;
    background: #f1eff4;
}

.domain-setup__preview-text span:first-child {
    width: 40%;
}

.domain-setup__preview-text span:last-child {
    width: 75%;
}

.domain-setup__preview-cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}

.domain-setup__preview-cards div {
    height: 75px;
    border-radius: 18px;
    background: #f5f3f7;
}

/* Help */

.domain-setup__help {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    margin-top: 25px;
    color: #8a8490;
    font-size: 12px;
}

.domain-setup__help a {
    color: var(--setup-primary);
    font-weight: 600;
}

.domain-setup__help a:hover {
    text-decoration: underline;
}

/* Bottom navigation */

.domain-setup__footer {
    position: sticky;
    bottom: 0;
    z-index: 10;
    border-top: 1px solid #eae7ef;
    background: #fff;
}

.domain-setup__footer-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    width: 100%;
    max-width: 1150px;
    min-height: 100px;
    margin: 0 auto;
    padding: 15px 24px;
}

.domain-setup__back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-height: 49px;
    padding: 0 20px;
    border: 1px solid #e0dbe9;
    border-radius: 12px;
    background: #fff;
    color: var(--setup-primary);
    font-size: 14px;
    font-weight: 600;
}

.domain-setup__back:hover {
    border-color: var(--setup-primary);
    background: #f7f4ff;
    color: var(--setup-primary);
}

.domain-setup__footer-actions {
    display: flex;
    align-items: center;
    gap: 45px;
}

.domain-setup__skip {
    color: var(--setup-primary);
    font-size: 13px;
    font-weight: 600;
}

.domain-setup__skip:hover {
    color: var(--setup-primary-dark);
}

.domain-setup__next {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    min-height: 49px;
    padding: 0 25px;
    border: none;
    border-radius: 12px;
    background: var(--setup-primary);
    color: #fff;
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.2s ease;
}

.domain-setup__next:hover {
    background: var(--setup-primary-dark);
    color: #fff;
    transform: translateY(-1px);
}

/* Responsive */

@media (max-width: 767px) {
    .domain-setup__main {
        padding: 40px 16px 60px;
    }

    .domain-setup__heading h1 {
        font-size: 27px;
        letter-spacing: -0.7px;
    }

    .domain-setup__heading p {
        font-size: 13px;
    }

    .domain-setup__notice {
        align-items: flex-start;
        padding: 17px;
    }

    .domain-setup__notice-badge {
        display: none;
    }

    .domain-setup__browser {
        border-radius: 18px;
    }

    .domain-setup__browser-header {
        padding: 13px;
        gap: 10px;
    }

    .domain-setup__browser-dots {
        gap: 5px;
    }

    .domain-setup__browser-dots span {
        width: 9px;
        height: 9px;
    }

    .domain-setup__browser-body {
        padding: 20px 17px;
    }

    .domain-setup__select-heading h3 {
        font-size: 15px;
    }

    .domain-setup__preview-hero {
        min-height: 110px;
        padding: 18px;
    }

    .domain-setup__preview-hero-image {
        width: 75px;
        height: 70px;
    }

    .domain-setup__preview-cards {
        gap: 8px;
    }

    .domain-setup__preview-cards div {
        height: 60px;
        border-radius: 12px;
    }

    .domain-setup__footer-inner {
        min-height: 85px;
        padding: 12px 16px;
    }

    .domain-setup__footer-actions {
        gap: 15px;
    }

    .domain-setup__skip {
        font-size: 11px;
        text-align: center;
    }

    .domain-setup__back,
    .domain-setup__next {
        padding: 0 14px;
        font-size: 12px;
    }
}

@media (max-width: 420px) {
    .domain-setup__footer-inner {
        flex-wrap: wrap;
    }

    .domain-setup__footer-actions {
        justify-content: space-between;
        width: 100%;
    }

    .domain-setup__back {
        min-height: 38px;
    }
}
</style>
