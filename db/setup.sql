@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap');

:root {
    --primary: #087fb5;
    --primary-dark: #075d88;
    --accent: #20b7a4;
    --ink: #172b3a;
    --muted: #718096;
    --surface: #ffffff;
    --page: #f3f7fa;
    --radius: 18px;
    --content-width: 1180px;
    --font-body: 'DM Sans', sans-serif;
    --font-heading: 'Plus Jakarta Sans', sans-serif;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    background: var(--page);
    color: var(--ink);
    font-family: var(--font-body);
    font-size: 15px;
    line-height: 1.6;
}

a {
    color: inherit;
    text-decoration: none;
}

button,
input,
select,
textarea {
    font: inherit;
}

.topbar {
    height: 76px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 max(5vw, 24px);
    box-shadow: 0 3px 18px #17364a0c;
    position: sticky;
    top: 0;
    z-index: 10;
}

.brand {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font: 800 23px var(--font-heading);
    letter-spacing: -1px;
    color: var(--ink);
}

.brand-mark {
    width: 34px;
    height: 34px;
    border-radius: 11px;
    background: linear-gradient(145deg, var(--primary), #25b9c5);
    display: grid;
    place-items: center;
    color: white;
    font-size: 19px;
}

.brand-dot {
    color: var(--accent);
}

.desktop-nav {
    display: flex;
    gap: 30px;
    color: #526577;
    font-weight: 600;
    font-size: 14px;
}

.desktop-nav a:hover,
.text-link:hover {
    color: var(--primary);
}

.login-link {
    padding: 10px 17px;
    border-radius: 12px;
    background: #eaf6fb;
    color: var(--primary);
    font-weight: 700;
}

.site-main {
    max-width: var(--content-width);
    margin: auto;
    padding: 30px 24px 70px;
}

.welcome-hero {
    min-height: 285px;
    border-radius: 26px;
    background: linear-gradient(112deg, #075e91, #078cb8 62%, #22b7ad);
    color: #fff;
    padding: 42px 48px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
    position: relative;
}

.hero-copy {
    max-width: 610px;
    position: relative;
    z-index: 2;
}

.eyebrow {
    font-size: 10px;
    letter-spacing: 1.8px;
    font-weight: 800;
    color: var(--primary);
    display: block;
    margin-bottom: 9px;
}

.welcome-hero .eyebrow {
    color: #bcefff;
}

.welcome-hero h1 {
    font: 800 clamp(29px, 4vw, 44px)/1.16 var(--font-heading);
    letter-spacing: -1.8px;
    margin: 8px 0 13px;
    max-width: 570px;
}

.welcome-hero h1 span {
    color: #9af0e4;
}

.welcome-hero p {
    color: #e0f6ff;
    max-width: 500px;
    margin: 0 0 24px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 19px;
    border: 0;
    border-radius: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.btn:hover {
    transform: translateY(-2px);
    filter: brightness(1.04);
}

.btn-light {
    background: #fff;
    color: var(--primary-dark);
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.btn-outline {
    background: white;
    border: 1px solid #dce5eb;
    color: #536779;
}

.btn-small {
    padding: 8px 13px;
    font-size: 13px;
}

.btn-full {
    width: 100%;
}

.hero-art {
    width: 280px;
    height: 230px;
    position: relative;
    flex-shrink: 0;
}

.hero-letter {
    position: absolute;
    inset: 10px 35px;
    display: grid;
    place-items: center;
    font: 800 190px var(--font-heading);
    color: #ffffff25;
    transform: rotate(-10deg);
}

.orbit {
    position: absolute;
    border: 1px solid #ffffff50;
    border-radius: 50%;
    transform: rotate(-25deg);
}

.orbit-one {
    width: 280px;
    height: 130px;
    top: 48px;
    left: 0;
}

.orbit-two {
    width: 230px;
    height: 190px;
    top: 20px;
    left: 25px;
}

.hero-spark {
    position: absolute;
    right: 30px;
    top: 8px;
    font-size: 44px;
    color: #a8f7e7;
}

.quick-section,
.content-section {
    margin-top: 37px;
}

.section-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    margin-bottom: 18px;
}

.section-heading h2,
.promo-banner h2 {
    font: 800 23px var(--font-heading);
    margin: 0;
    letter-spacing: -.6px;
}

.section-heading .eyebrow {
    margin: 0 0 3px;
}

.quick-grid {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 13px;
}

.quick-item {
    background: #fff;
    border: 1px solid #edf1f4;
    border-radius: 17px;
    min-height: 115px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 9px;
    box-shadow: 0 5px 18px #17364a08;
    transition: .2s;
}

.quick-item:hover {
    transform: translateY(-4px);
    border-color: #b8deed;
}

.quick-item b {
    font-size: 12px;
}

.quick-icon {
    width: 49px;
    height: 49px;
    border-radius: 16px;
    display: grid;
    place-items: center;
    font-size: 23px;
    font-weight: 800;
}

.coral {
    background: #fff0eb;
    color: #f07852;
}

.blue {
    background: #e8f5ff;
    color: #248ac5;
}

.purple {
    background: #f1edff;
    color: #8666d9;
}

.pink {
    background: #ffedf5;
    color: #df6d9b;
}

.green {
    background: #e8f8f0;
    color: #2eaa78;
}

.orange {
    background: #fff4e6;
    color: #d98b2c;
}

.teal {
    background: #e5f8f6;
    color: #169c91;
}

.gray {
    background: #eef2f6;
    color: #617487;
}

.text-link {
    font-weight: 800;
    color: var(--primary);
    font-size: 13px;
}

.anime-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 17px;
}

.anime-card {
    min-width: 0;
}

.poster-wrap {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    background: #dfeaf0;
    aspect-ratio: 2 / 2.85;
    box-shadow: 0 8px 22px #17364a12;
}

.poster-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .35s;
}

.anime-card:hover .poster-wrap img {
    transform: scale(1.045);
}

.poster-rating {
    position: absolute;
    left: 9px;
    top: 9px;
    padding: 4px 8px;
    border-radius: 8px;
    background: #102a3cce;
    color: #fff;
    font-size: 11px;
    font-weight: 800;
}

.anime-card-info h3 {
    font-size: 14px;
    margin: 10px 0 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.anime-card-info p {
    font-size: 11px;
    color: var(--muted);
    margin: 0;
}

.anime-card-info p span {
    padding: 0 4px;
}

.promo-banner {
    margin-top: 40px;
    background: #e6f5f7;
    border-radius: 22px;
    padding: 28px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.promo-banner p {
    color: #617887;
    margin: 6px 0 0;
}

.page-intro {
    padding: 25px 0 15px;
}

.page-intro h1 {
    font: 800 34px var(--font-heading);
    margin: 0 0 5px;
}

.page-intro p {
    margin: 0;
    color: var(--muted);
}

.catalog-tools {
    background: #fff;
    border-radius: 18px;
    padding: 17px;
    margin: 15px 0 28px;
    box-shadow: 0 5px 18px #17364a08;
}

.search-form {
    display: flex;
    align-items: center;
    gap: 10px;
}

.search-form > span {
    font-size: 25px;
    color: var(--muted);
}

.search-form input {
    flex: 1;
    border: 0;
    outline: 0;
    min-width: 0;
    padding: 10px;
}

.filter-row {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 12px;
}

.filter-row a {
    font-size: 12px;
    padding: 7px 12px;
    border-radius: 20px;
    background: #f1f5f8;
    color: #607384;
}

.filter-row a.filter-active {
    background: #e0f3fa;
    color: var(--primary);
    font-weight: 800;
}

.filter-row select {
    margin-left: auto;
    padding: 8px;
    border: 1px solid #e1e8ed;
    border-radius: 10px;
    background: white;
    color: var(--ink);
}

.empty-state {
    grid-column: 1 / -1;
    background: #fff;
    padding: 30px;
    border-radius: 16px;
    color: var(--muted);
    text-align: center;
}

.detail-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 38px;
    align-items: start;
    padding: 25px 0;
}

.detail-poster img {
    width: 100%;
    border-radius: 20px;
    box-shadow: 0 15px 35px #16344920;
}

.detail-copy {
    padding: 20px 0;
}

.detail-copy h1 {
    font: 800 36px var(--font-heading);
    margin: 0 0 12px;
}

.detail-copy > p {
    color: #526779;
    max-width: 700px;
}

.detail-meta {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.detail-meta span {
    background: #e8f3f8;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 800;
    color: var(--primary-dark);
}

.genre-line {
    font-weight: 800;
    color: var(--primary) !important;
}

.back-link {
    display: inline-block;
    margin-top: 17px;
    color: var(--primary);
    font-weight: 700;
    font-size: 13px;
}

.watch-page h1 {
    font: 800 28px var(--font-heading);
}

.video-frame {
    aspect-ratio: 16 / 9;
    background: #0d1720;
    border-radius: 18px;
    overflow: hidden;
    margin-top: 15px;
}

.video-frame iframe {
    width: 100%;
    height: 100%;
    border: 0;
}

.video-placeholder {
    height: 100%;
    display: grid;
    place-content: center;
    text-align: center;
    color: #d8e4ec;
}

.video-placeholder span {
    font-size: 50px;
}

.muted {
    color: var(--muted);
    font-size: 13px;
}

.site-footer {
    background: #102d43;
    color: #d8e8f1;
    padding: 38px 24px 25px;
}

.footer-inner {
    max-width: var(--content-width);
    margin: auto;
    text-align: center;
}

.footer-brand {
    color: white;
}

.footer-inner p {
    color: #aac1cf;
}

.footer-links {
    display: flex;
    justify-content: center;
    gap: 22px;
    font-size: 13px;
    margin: 18px 0 25px;
}

.footer-inner small {
    color: #88a4b5;
}

.mobile-bottom-nav {
    display: none;
}

.admin-body {
    background: #f3f6f9;
}

.admin-topbar {
    height: 70px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 4vw;
    border-bottom: 1px solid #e8edf1;
}

.admin-label {
    font-size: 11px;
    letter-spacing: 1.5px;
    font-weight: 800;
    color: #7c8c98;
}

.admin-shell {
    display: grid;
    grid-template-columns: 225px 1fr;
    min-height: calc(100vh - 70px);
}

.admin-sidebar {
    background: #fff;
    border-right: 1px solid #e8edf1;
    padding: 25px 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.admin-sidebar a {
    padding: 12px 13px;
    border-radius: 10px;
    color: #526779;
    font-weight: 700;
    font-size: 13px;
}

.admin-sidebar a:hover {
    background: #eaf6fb;
    color: var(--primary);
}

.admin-content {
    padding: 32px;
    min-width: 0;
}

.admin-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 23px;
}

.admin-heading h1 {
    font: 800 28px var(--font-heading);
    margin: 0;
}

.admin-heading p {
    color: var(--muted);
    margin: 3px 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.stat-card,
.admin-panel {
    background: #fff;
    border: 1px solid #edf1f4;
    border-radius: 16px;
    padding: 20px;
}

.stat-card span,
.stat-card small {
    display: block;
    color: var(--muted);
    font-size: 12px;
}

.stat-card strong {
    display: block;
    font: 800 32px var(--font-heading);
    margin: 5px 0;
}

.admin-panel h2 {
    font: 800 17px var(--font-heading);
    margin: 0;
}

.panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    border-collapse: collapse;
    width: 100%;
    font-size: 13px;
}

th,
td {
    text-align: left;
    padding: 12px 10px;
    border-bottom: 1px solid #edf1f4;
    white-space: nowrap;
}

th {
    color: #718096;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.table-poster {
    width: 38px;
    height: 52px;
    object-fit: cover;
    border-radius: 6px;
    vertical-align: middle;
}

.actions {
    display: flex;
    gap: 9px;
    align-items: center;
}

.actions form {
    margin: 0;
}

.action-edit,
.action-delete {
    border: 0;
    background: none;
    cursor: pointer;
    font-weight: 800;
    font-size: 12px;
}

.action-edit {
    color: var(--primary);
}

.action-delete {
    color: #dc5b5b;
}

.form-panel {
    max-width: 800px;
}

.admin-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.admin-form label {
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-weight: 700;
    font-size: 13px;
    color: #42586a;
}

.admin-form input,
.admin-form select,
.admin-form textarea {
    width: 100%;
    border: 1px solid #dce5eb;
    border-radius: 10px;
    padding: 11px 12px;
    outline: none;
    background: white;
    color: var(--ink);
}

.admin-form input:focus,
.admin-form select:focus,
.admin-form textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px #087fb51a;
}

.admin-form small {
    font-size: 11px;
    color: var(--muted);
    font-weight: 400;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 5px;
}

.poster-preview {
    display: flex;
    align-items: center;
    gap: 12px;
}

.poster-preview p {
    font-size: 13px;
    color: var(--muted);
}

.alert {
    padding: 11px 13px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 15px;
}

.alert-error {
    background: #fff0f0;
    color: #b33e3e;
}

.alert-success {
    background: #e8f8f0;
    color: #24784e;
}

.login-page {
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 22px;
    background: linear-gradient(145deg, #e7f2f7, #f7fafc);
}

.login-card {
    width: min(100%, 430px);
    background: #fff;
    border-radius: 24px;
    padding: 35px;
    box-shadow: 0 20px 60px #17364a18;
    text-align: center;
}

.login-brand {
    justify-content: center;
}

.login-lock {
    width: 62px;
    height: 62px;
    background: #e7f4fa;
    color: var(--primary);
    border-radius: 18px;
    display: grid;
    place-items: center;
    font-size: 27px;
    margin: 25px auto 12px;
}

.login-card h1 {
    font: 800 23px var(--font-heading);
    margin: 0;
}

.login-card > p {
    color: var(--muted);
    font-size: 13px;
    margin: 5px 0 24px;
}

.login-card .admin-form {
    text-align: left;
}

.centered {
    display: block;
}

.login-hint {
    display: block;
    color: #8998a3;
    margin-top: 20px;
    font-size: 11px;
}

@media (max-width: 900px) {

    .quick-grid {
        grid-template-columns: repeat(4, 1fr);
    }

    .anime-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .hero-art {
        width: 190px;
    }

    .hero-letter {
        font-size: 145px;
    }

    .orbit-one {
        width: 200px;
    }

    .orbit-two {
        width: 180px;
    }

}

@media (max-width: 600px) {

    .topbar {
        height: 64px;
        padding: 0 17px;
    }

    .desktop-nav {
        display: none;
    }

    .site-main {
        padding: 18px 15px 35px;
    }

    .welcome-hero {
        padding: 27px 23px;
        min-height: 250px;
    }

    .hero-art {
        position: absolute;
        right: -60px;
        opacity: .45;
    }

    .welcome-hero h1 {
        font-size: 31px;
    }

    .quick-section,
    .content-section {
        margin-top: 28px;
    }

    .quick-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 9px;
    }

    .quick-item {
        min-height: 100px;
        border-radius: 14px;
    }

    .quick-icon {
        width: 42px;
        height: 42px;
        font-size: 20px;
    }

    .quick-item b {
        font-size: 10px;
    }

    .anime-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .anime-card-info h3 {
        font-size: 13px;
    }

    .promo-banner {
        padding: 22px;
        align-items: flex-start;
        flex-direction: column;
    }

    .page-intro h1 {
        font-size: 29px;
    }

    .filter-row {
        gap: 6px;
    }

    .filter-row select {
        margin-left: 0;
    }

    .detail-layout {
        grid-template-columns: 115px 1fr;
        gap: 18px;
    }

    .detail-copy {
        padding: 0;
    }

    .detail-copy h1 {
        font-size: 24px;
    }

    .detail-copy > p {
        font-size: 13px;
    }

    .mobile-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        height: 62px;
        background: #fff;
        border-top: 1px solid #e7edf1;
        display: flex;
        justify-content: space-around;
        align-items: center;
        z-index: 20;
        padding-bottom: env(safe-area-inset-bottom);
    }

    .mobile-bottom-nav a {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0;
        font-size: 10px;
        color: #687b8a;
        font-weight: 700;
    }

    .mobile-bottom-nav a span {
        font-size: 21px;
        color: var(--primary);
    }

    .site-footer {
        padding-bottom: 82px;
    }

    .admin-shell {
        grid-template-columns: 1fr;
    }

    .admin-sidebar {
        display: flex;
        flex-direction: row;
        overflow: auto;
        padding: 10px;
    }

    .admin-sidebar .eyebrow {
        display: none;
    }

    .admin-sidebar a {
        white-space: nowrap;
    }

    .admin-content {
        padding: 20px 14px;
    }

    .admin-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .stats-grid {
        grid-template-columns: 1fr 1fr;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .admin-topbar {
        padding: 0 15px;
    }

    .admin-label {
        display: none;
    }

    .login-card {
        padding: 27px 22px;
    }

}