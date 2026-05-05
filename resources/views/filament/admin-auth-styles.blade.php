<style>
    .fi-simple-layout {
        min-height: 100vh;
        background:
            radial-gradient(circle at 18% 10%, rgba(255, 95, 0, 0.16), transparent 30rem),
            linear-gradient(180deg, #111111 0%, #171717 52%, #f7f4ef 52%, #f7f4ef 100%);
    }

    .fi-simple-main-ctn {
        padding: 2rem 1rem;
    }

    .fi-simple-main {
        width: min(100%, 30rem);
    }

    .fi-simple-page {
        border: 1px solid rgba(23, 23, 23, 0.08);
        border-radius: 1.25rem;
        background: #ffffff;
        box-shadow: 0 24px 70px rgba(0, 0, 0, 0.24);
        overflow: hidden;
    }

    .fi-simple-page-content {
        gap: 1.25rem;
        padding: 1.5rem;
    }

    .fi-simple-page .fi-logo,
    .fi-simple-page img[alt="Ian Design Agency"] {
        max-height: 3rem;
        width: auto;
    }

    .fi-simple-page h1 {
        color: #171717;
        font-weight: 800;
        letter-spacing: 0;
    }

    .fi-simple-page .fi-simple-header-subheading,
    .fi-simple-page .fi-section-description,
    .fi-simple-page p {
        color: #5f6572;
    }

    .fi-simple-page form {
        gap: 1rem;
    }

    .fi-simple-page .fi-fo-field-wrp-label label,
    .fi-simple-page .fi-checkbox-list-option-label,
    .fi-simple-page .fi-fo-checkbox-list-option-label {
        color: #222222;
        font-weight: 700;
    }

    .fi-simple-page .fi-input-wrp {
        overflow: hidden;
        border: 1px solid #d8dce3;
        border-radius: 0.85rem;
        background: #ffffff;
        box-shadow: 0 1px 2px rgba(17, 24, 39, 0.06);
    }

    .fi-simple-page .fi-input-wrp:focus-within {
        border-color: #ea7400;
        box-shadow: 0 0 0 3px rgba(234, 116, 0, 0.18);
    }

    .fi-simple-page input,
    .fi-simple-page .fi-input {
        border-radius: 0.75rem;
        background: #ffffff;
        color: #111827;
        caret-color: #ea7400;
    }

    .fi-simple-page input::placeholder,
    .fi-simple-page .fi-input::placeholder {
        color: #7a8190;
        opacity: 1;
    }

    .fi-simple-page input:-webkit-autofill,
    .fi-simple-page input:-webkit-autofill:hover,
    .fi-simple-page input:-webkit-autofill:focus {
        -webkit-text-fill-color: #111827;
        box-shadow: 0 0 0 1000px #ffffff inset;
    }

    .fi-simple-page .fi-input-wrp-prefix,
    .fi-simple-page .fi-input-wrp-suffix {
        background: #f5f6f8;
        color: #4b5563;
    }

    .fi-simple-page .fi-icon-btn {
        color: #4b5563;
    }

    .fi-simple-page .fi-checkbox-input,
    .fi-simple-page input[type="checkbox"] {
        border-color: #b8bfcc;
        background: #ffffff;
        color: #ea7400;
    }

    .fi-simple-page .fi-ac {
        margin-top: 0.25rem;
    }

    .fi-simple-page .fi-btn {
        border-radius: 0.75rem;
        background: #e66f00;
        color: #ffffff;
        font-weight: 800;
        box-shadow: 0 12px 24px rgba(230, 111, 0, 0.2);
    }

    .fi-simple-page .fi-btn:hover,
    .fi-simple-page .fi-btn:focus {
        background: #c95f00;
        color: #ffffff;
    }

    .ida-admin-login-intro {
        display: grid;
        gap: 0.85rem;
        border-radius: 1rem;
        border: 1px solid #e8e3dc;
        background: #f7f4ef;
        padding: 1rem;
    }

    .ida-admin-login-kicker {
        margin: 0;
        color: #4d4d4d;
        font-size: 0.8rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .ida-admin-login-points {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.5rem;
    }

    .ida-admin-login-points span {
        border-radius: 999px;
        background: #171717;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.45rem 0.55rem;
        text-align: center;
        white-space: nowrap;
    }

    @media (min-width: 768px) {
        .fi-simple-main-ctn {
            padding: 4rem 1rem;
        }

        .fi-simple-page-content {
            padding: 2rem;
        }
    }
</style>
