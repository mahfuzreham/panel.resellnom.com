<!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="color-scheme" content="light dark">
<title>@yield('title', config('app.name')) · ResellNom</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:#172033;background:#f4f7fb;font-synthesis:none;text-rendering:optimizeLegibility;--bg:#f4f7fb;--surface:#fff;--surface-2:#f8fafc;--text:#172033;--muted:#64748b;--border:#e5eaf1;--brand:#2563eb;--brand-dark:#1d4ed8;--soft:#eff6ff;--danger:#b91c1c;--success:#166534;--shadow:0 10px 30px rgba(15,23,42,.06)}
:root[data-theme=dark]{color-scheme:dark;--bg:#0b1220;--surface:#111c2e;--surface-2:#172338;--text:#e5edf8;--muted:#9aabc2;--border:#26364d;--brand:#60a5fa;--brand-dark:#3b82f6;--soft:#172d4b;--danger:#fca5a5;--success:#86efac;--shadow:0 10px 30px rgba(0,0,0,.18)}
*{box-sizing:border-box}html{min-height:100%;background:var(--bg)}body{margin:0;min-height:100vh;background:var(--bg);color:var(--text);font-size:14px;line-height:1.55}a{color:var(--brand);text-underline-offset:3px}button,input,select,textarea{font:inherit}.top{position:sticky;top:0;z-index:20;background:#101a2b;color:#fff;padding:0 max(20px,calc((100% - 1180px)/2));min-height:68px;display:flex;align-items:center;justify-content:space-between;gap:18px;box-shadow:0 4px 18px #0f172a18}.brand{font-size:22px;font-weight:900;letter-spacing:-.7px;color:#fff;text-decoration:none;white-space:nowrap}.brand span{color:#60a5fa}.nav{display:flex;align-items:center;justify-content:flex-end;gap:8px;flex-wrap:wrap}.nav a,.nav button{color:#dbeafe;text-decoration:none;background:transparent;border:0;border-radius:8px;padding:9px 11px;font:inherit;font-weight:650;cursor:pointer}.nav a:hover,.nav button:hover{background:#ffffff14;color:#fff}.nav form{margin:0}.theme-toggle{border:1px solid #ffffff35!important}.wrap,.container{width:min(1180px,100%);margin:30px auto;padding:0 20px}.container{max-width:1180px}.card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:21px;box-shadow:var(--shadow);color:var(--text)}.grid,.row{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr));gap:17px}.muted,.text-secondary{color:var(--muted)!important}.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:40px;background:var(--brand);color:white!important;text-decoration:none;border:1px solid var(--brand);padding:9px 15px;border-radius:9px;font-weight:750;cursor:pointer;transition:background .15s,border-color .15s,transform .15s}.btn:hover{background:var(--brand-dark);border-color:var(--brand-dark)}.btn:focus-visible,a:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible,button:focus-visible{outline:3px solid #93c5fd;outline-offset:2px}.btn-light,.btn-outline-primary,.btn-outline-secondary{background:var(--soft);color:var(--brand)!important;border-color:var(--border)}.btn-light:hover,.btn-outline-primary:hover,.btn-outline-secondary:hover{background:var(--brand);color:white!important}.btn-success{background:#15803d;border-color:#15803d}.btn-outline-danger{background:transparent;color:var(--danger)!important;border-color:#ef444455}.btn-sm{min-height:32px;padding:6px 10px;font-size:12px}.field,.form-control,.form-select{display:block;width:100%;min-height:42px;padding:10px 12px;border:1px solid var(--border);border-radius:9px;background:var(--surface);color:var(--text);font:inherit}.field:focus,.form-control:focus,.form-select:focus{border-color:var(--brand);outline:3px solid #3b82f620}.label,.form-label{display:block;font-size:13px;font-weight:750;margin:14px 0 6px;color:var(--text)}textarea.field,textarea.form-control{min-height:90px;resize:vertical}.alert{padding:12px 15px;border-radius:10px;background:#dcfce7;color:#166534;margin:14px 0;border:1px solid #bbf7d0}.alert-info{background:#eff6ff;color:#1e40af;border-color:#bfdbfe}.alert-warning{background:#fffbeb;color:#92400e;border-color:#fde68a}.alert-danger{background:#fef2f2;color:#991b1b;border-color:#fecaca}.error{color:var(--danger);font-size:13px}.table-responsive{width:100%;overflow-x:auto;border:1px solid var(--border);border-radius:12px}.table{width:100%;border-collapse:collapse;text-align:left;color:var(--text);margin:0}.table th,.table td{padding:12px 13px;border-bottom:1px solid var(--border);vertical-align:middle;white-space:normal}.table thead th{font-size:11px;text-transform:uppercase;letter-spacing:.055em;color:var(--muted);background:var(--surface-2);font-weight:800}.table tbody tr:last-child td{border-bottom:0}.table tbody tr:hover{background:var(--surface-2)}table{max-width:100%}h1,h2,h3{letter-spacing:-.035em;line-height:1.2;margin-top:0;color:var(--text)}h1{font-size:clamp(25px,4vw,32px);margin-bottom:8px}h2{font-size:20px;margin-bottom:12px}h3,.h3{font-size:22px}.h5{font-size:17px}.small,small{font-size:12px}.mb-0{margin-bottom:0}.mb-2{margin-bottom:8px}.mb-3{margin-bottom:16px}.mt-2{margin-top:8px}.mt-3{margin-top:16px}.mt-4{margin-top:24px}.py-4{padding-top:24px;padding-bottom:24px}.p-3{padding:16px}.p-3.border{border:1px solid var(--border);border-radius:12px}.rounded{border-radius:10px}.border{border:1px solid var(--border)}.d-none{display:none!important}.d-flex{display:flex}.flex-column{flex-direction:column}.gap-1{gap:5px}.gap-3{gap:16px}.align-middle td,.align-middle th{vertical-align:middle}.text-center{text-align:center}.text-secondary{color:var(--muted)}.form-label{margin-top:0}.card-body{padding:20px;display:flex;flex-direction:column;gap:12px}.row{grid-template-columns:minmax(0,1.35fr) minmax(300px,1fr)}.g-4{gap:22px}.gateway-form{display:flex;flex-direction:column;gap:13px}.gateway-form h2{margin-bottom:0}.review-form{display:flex;flex-direction:column;gap:7px;min-width:150px}.status{display:inline-flex;align-items:center;padding:4px 9px;border-radius:999px;background:var(--surface-2);border:1px solid var(--border);font-size:11px;font-weight:800;text-transform:capitalize;white-space:nowrap}.status-active,.status-approved,.status-paid{background:#dcfce7;color:#166534;border-color:#bbf7d0}.status-pending,.status-provisioning,.status-unpaid,.status-partially_paid{background:#fef3c7;color:#92400e;border-color:#fde68a}.status-failed,.status-provision_failed,.status-rejected,.status-overdue{background:#fee2e2;color:#991b1b;border-color:#fecaca}.container.py-4{padding-top:24px;padding-bottom:24px}.pagination{display:flex;gap:6px;list-style:none;padding:14px 0;margin:0;flex-wrap:wrap}.pagination a,.pagination span{display:block;padding:7px 11px;border:1px solid var(--border);border-radius:8px;text-decoration:none;background:var(--surface);color:var(--text)}.pagination .active span{background:var(--brand);color:white;border-color:var(--brand)}hr{border:0;border-top:1px solid var(--border)}details summary{color:var(--brand)}input[type=checkbox]{width:16px;height:16px;accent-color:var(--brand)}.stack{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
@media(max-width:760px){.row{grid-template-columns:1fr}.top{position:static;align-items:flex-start;padding:14px 16px;flex-direction:column;gap:8px}.nav{justify-content:flex-start;width:100%;gap:3px}.nav a,.nav button{padding:8px}.wrap,.container{margin:20px auto;padding:0 14px}.card{padding:17px}.grid,.row{grid-template-columns:1fr}.table th,.table td{padding:10px;font-size:12px}.btn{min-height:38px}.nav form{display:inline-flex}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;transition:none!important}}

/* WHMCS-inspired administration shell */
.admin-shell{min-height:100vh;display:grid;grid-template-columns:250px minmax(0,1fr);background:var(--bg)}
.admin-sidebar{background:#111b2d;color:#dbe5f4;min-height:100vh;padding:22px 14px;position:sticky;top:0;height:100vh;overflow-y:auto}
.admin-logo{display:flex;align-items:center;gap:10px;padding:2px 10px 24px;color:#fff;text-decoration:none;font-size:21px;font-weight:900;letter-spacing:-.6px}
.admin-logo-mark{width:34px;height:34px;border-radius:10px;background:#2563eb;display:grid;place-items:center;color:white;font-size:17px}
.admin-side-label{padding:17px 11px 7px;color:#7f91aa;font-size:10px;font-weight:850;letter-spacing:.12em;text-transform:uppercase}
.admin-nav{display:flex;flex-direction:column;gap:4px}.admin-nav a{display:flex;align-items:center;gap:11px;padding:10px 12px;border-radius:9px;color:#bdcbe0;text-decoration:none;font-weight:650;font-size:13px;transition:.15s}.admin-nav a:hover,.admin-nav a.active{background:#233653;color:#fff}.admin-nav a.active{box-shadow:inset 3px 0 #60a5fa}.admin-nav .nav-icon{width:19px;text-align:center;font-size:15px}
.admin-main{min-width:0}.admin-topbar{height:68px;background:var(--surface);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 28px;gap:16px;position:sticky;top:0;z-index:15}.admin-topbar-title{font-weight:750;font-size:14px}.admin-topbar-meta{display:flex;align-items:center;gap:14px;color:var(--muted);font-size:12px}.admin-content{max-width:1500px;margin:0 auto;padding:28px}.admin-content .card{box-shadow:0 2px 8px rgba(15,23,42,.035)}.admin-page-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:22px}.admin-page-heading p{margin:5px 0 0;color:var(--muted)}.admin-mobile-menu{display:none;background:transparent;border:1px solid var(--border);border-radius:8px;padding:7px 10px;color:var(--text)}
.admin-content .table-responsive{background:var(--surface)}.admin-content .table th{white-space:nowrap}.admin-content .table td{font-size:13px}.admin-content .form-control,.admin-content .form-select,.admin-content .field{background:var(--surface)}
@media(max-width:900px){.admin-shell{grid-template-columns:1fr}.admin-sidebar{position:fixed;left:-270px;top:0;width:250px;z-index:40;transition:left .2s;box-shadow:12px 0 35px #0003}.admin-shell.sidebar-open .admin-sidebar{left:0}.admin-mobile-menu{display:inline-flex}.admin-topbar{padding:0 16px}.admin-content{padding:20px 14px}}
@media(max-width:520px){.admin-topbar-meta .admin-user-label{display:none}.admin-content{padding-top:16px}}

/* RN 1.0.1 WHMCS/Bolt-inspired classic admin skin */
:root{--bg:#202020;--surface:#303030;--surface-2:#292929;--text:#e6e6e6;--muted:#a6a6a6;--border:#414141;--brand:#2581b7;--brand-dark:#176a9c;--soft:#203b50;--shadow:0 2px 7px rgba(0,0,0,.2)}
:root[data-theme=light]{--bg:#e9edf1;--surface:#fff;--surface-2:#f5f7f9;--text:#202b36;--muted:#667788;--border:#d7dee5;--brand:#2581b7;--brand-dark:#176a9c;--soft:#e7f2f9;--shadow:0 2px 7px rgba(0,0,0,.07)}
.admin-shell{display:grid;grid-template-columns:230px minmax(0,1fr);background:var(--bg)}
.admin-sidebar{background:#252525;padding:15px 10px}
.admin-logo{height:46px;padding:0 9px 12px;font-size:25px;font-style:italic;letter-spacing:1px}
.admin-logo-mark{background:transparent;width:32px;height:32px;font-size:0;position:relative}
.admin-logo-mark:before{content:"R";font-size:19px;font-style:normal;font-weight:900;color:#fff;background:#2581b7;border-radius:5px;width:32px;height:32px;display:grid;place-items:center}
.admin-side-label{padding:17px 10px 6px;color:#969696;font-size:10px}
.admin-nav{gap:2px}
.admin-nav a{border-radius:5px;padding:10px 11px;color:#c8c8c8;font-size:13px;font-weight:550}
.admin-nav a:hover,.admin-nav a.active{background:#2581b7;color:#fff;box-shadow:none}
.admin-nav a.active{border-left:0}
.admin-main{background:var(--bg)}
.admin-topbar{height:61px;background:#2179ad;color:white;border:0;padding:0 24px;box-shadow:none}
.admin-topbar-title{color:white;font-size:14px}
.admin-topbar-meta{color:#e6f4ff}
.admin-topbar .theme-toggle{color:white!important;border-color:#ffffff55!important;background:#ffffff12}
.admin-topbar .btn-light{background:#155f90;border-color:#155f90;color:white!important}
.admin-content{max-width:none;padding:25px 22px}
.admin-content .card{border-radius:4px;box-shadow:none;background:var(--surface);border-color:var(--border)}
.admin-content h1,.admin-content h2,.admin-content h3{font-weight:600;letter-spacing:-.02em}
.admin-content .table thead th{background:#292929;color:#a9b7c5}
.admin-content .table tbody tr:hover{background:#383838}
.admin-content .field,.admin-content .form-control,.admin-content .form-select{border-radius:3px}
.admin-content .btn{border-radius:3px}
.admin-content .admin-page-heading{margin-bottom:18px}
.admin-content .status{border-radius:3px}
@media(max-width:900px){.admin-shell{grid-template-columns:1fr}.admin-sidebar{left:-250px;width:230px}.admin-shell.sidebar-open .admin-sidebar{left:0}.admin-content{padding:18px 14px}}


/* Dashboard widgets: classic WHMCS-inspired Bolt layout */
.whmcs-dashboard{display:grid;grid-template-columns:minmax(0,1fr) 275px;gap:18px;align-items:start}
.whmcs-primary{min-width:0}.whmcs-heading{display:flex;justify-content:space-between;align-items:center;gap:18px;margin-bottom:19px}.whmcs-heading h1{font-size:27px;margin:2px 0 5px}.whmcs-heading p{color:#aeb9c5;margin:0}.whmcs-kicker{font-size:10px;font-weight:850;letter-spacing:.12em;color:#78b9e3}
.whmcs-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:18px}
.whmcs-kpi{min-height:95px;position:relative;overflow:hidden;border-radius:5px;padding:15px 16px;color:#fff;text-decoration:none;display:flex;flex-direction:column;justify-content:center;box-shadow:0 2px 5px #0002}
.whmcs-kpi strong{font-size:29px;line-height:1.1;font-weight:850}.whmcs-kpi span{font-size:12px;font-weight:750;margin-top:6px}.whmcs-kpi i{position:absolute;right:12px;bottom:-19px;font-size:76px;opacity:.18;transform:rotate(-18deg);font-style:normal}.whmcs-kpi:hover{filter:brightness(1.08);color:white}
.kpi-green{background:#36a653}.kpi-pink{background:#dc3c88}.kpi-orange{background:#f17a12}.kpi-cyan{background:#28a2b7}
.whmcs-widget-grid{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(245px,.85fr);gap:14px}
.whmcs-panel{background:#303030;border:1px solid #454545;border-radius:4px;padding:13px 14px;min-width:0;color:#ddd}
.whmcs-panel header,.right-widget header{display:flex;align-items:center;justify-content:space-between;gap:10px;border-bottom:2px solid #2581b7;padding:0 0 9px;margin-bottom:12px;color:#58a8d8;font-size:13px}
.whmcs-panel header span{font-size:9px;color:#8f9ba5;letter-spacing:.07em}
.system-overview{min-height:285px}.whmcs-legend{display:flex;justify-content:center;gap:16px;flex-wrap:wrap;color:#aaa;font-size:10px;margin:15px 0}.whmcs-legend i{display:inline-block;width:13px;height:8px;margin-right:4px;border:1px solid #aaa}.legend-orders{background:#777}.legend-payments{background:#3159ce}.legend-services{background:#29994d}
.whmcs-chart{height:170px;display:grid;grid-template-columns:35px 1fr;gap:8px}.chart-y{display:flex;flex-direction:column;justify-content:space-between;color:#8c8c8c;font-size:9px;text-align:right}.chart-area{position:relative;display:flex;flex-direction:column;justify-content:space-between}.chart-grid-lines{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:space-between}.chart-grid-lines i{display:block;border-top:1px solid #414141}.chart-empty{position:relative;z-index:1;display:flex;flex-direction:column;align-items:center;justify-content:center;height:130px;color:#c7c7c7}.chart-empty b{font-size:22px}.chart-empty span{font-size:10px;color:#999}.chart-x{display:flex;justify-content:space-around;position:relative;z-index:1;color:#999;font-size:9px}
.whmcs-footnote{font-size:10px;color:#999;margin:12px 0 0}
.automation-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 13px}.automation-grid div{padding:12px 3px;border-bottom:1px solid #414141;display:flex;flex-direction:column;gap:5px}.automation-grid small,.billing-grid small,.activity-counts small{color:#aaa;font-size:10px}.automation-grid b{font-size:21px;color:#e8e8e8}.automation-status{padding-top:12px}.automation-status p{font-size:10px;color:#aaa;margin:8px 0 0}
.billing-panel,.client-activity,.recent-invoices{grid-column:1/-1}.billing-grid{display:grid;grid-template-columns:repeat(4,1fr)}.billing-grid div{padding:11px;border-right:1px solid #444;display:flex;flex-direction:column;gap:4px}.billing-grid div:last-child{border:0}.billing-grid b{font-size:19px}.money-green{color:#55c46d}.money-orange{color:#f69a48}.money-pink{color:#e45c9c}.activity-counts{display:flex;gap:35px}.activity-counts div{display:flex;flex-direction:column}.activity-counts b{font-size:23px;color:#6fc18a}
.whmcs-rightbar{background:#262626;border:1px solid #3b3b3b;border-radius:4px;padding:12px 13px;min-width:0;color:#ccc}.right-widget{margin-bottom:23px}.right-widget:last-child{margin-bottom:0}.right-widget header{font-size:14px;color:#ddd;font-weight:650}.right-widget header span{color:#aaa}.right-widget>a{display:block;padding:5px 2px;color:#aaa;text-decoration:none;font-size:12px}.right-widget>a:hover{color:#fff}.right-widget p{font-size:11px;color:#bdbdbd;margin:8px 0}.right-widget p b{color:#e0e0e0}.right-widget .label{color:#aaa;font-size:11px}.right-widget .field{background:#3a3a3a;border:1px solid #505050;color:#eee;border-radius:3px;font-size:12px}
.admin-shell{background:#202020;color:#ddd}.admin-main{background:#202020}.admin-content{color:#ddd}.admin-content .admin-page-heading p{color:#aeb9c5}.admin-content .card{background:#303030;border-color:#454545;color:#ddd}.admin-content .card h2,.admin-content .card strong{color:#e1e1e1}.admin-content .table-responsive{background:#303030;border-color:#454545}.admin-content .table{color:#ddd}.admin-content .table thead th{background:#292929;color:#aaa;border-color:#454545}.admin-content .table td{border-color:#414141}.admin-content .table tbody tr:hover{background:#383838}.admin-content .muted{color:#a7a7a7!important}.admin-content .field,.admin-content .form-control,.admin-content .form-select{background:#383838;border-color:#505050;color:#eee}.admin-content .status{background:#3a3a3a;color:#ddd;border-color:#555}.admin-content .status-active,.admin-content .status-paid{background:#21452b;color:#a7e3b2;border-color:#397b49}.admin-content .status-pending,.admin-content .status-unpaid,.admin-content .status-overdue{background:#59431e;color:#f6d18b;border-color:#80602b}
@media(max-width:1150px){.whmcs-dashboard{grid-template-columns:minmax(0,1fr)}.whmcs-rightbar{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.right-widget{margin:0}.whmcs-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.whmcs-widget-grid{grid-template-columns:1fr}.whmcs-rightbar{grid-template-columns:1fr}.whmcs-heading{align-items:flex-start;flex-direction:column}.billing-grid{grid-template-columns:repeat(2,1fr)}.billing-grid div:nth-child(2){border-right:0}.billing-grid div:nth-child(-n+2){border-bottom:1px solid #444}.whmcs-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:430px){.whmcs-kpis{grid-template-columns:1fr 1fr;gap:8px}.whmcs-kpi{min-height:82px;padding:11px}.whmcs-kpi strong{font-size:24px}.whmcs-kpi span{font-size:10px}.billing-grid b{font-size:15px}}


/* WHMCS-style collapsible sidebar dropdown menus */
.admin-menu-group{display:flex;flex-direction:column;gap:2px}
.admin-menu-toggle{width:100%;display:flex;align-items:center;gap:11px;padding:10px 11px;border:0;border-radius:5px;background:transparent;color:#c8c8c8;text-align:left;font:inherit;font-size:13px;font-weight:550;cursor:pointer}
.admin-menu-toggle:hover,.admin-menu-toggle.active{background:#343434;color:#fff}
.admin-menu-toggle .nav-icon{width:19px;text-align:center;font-size:15px}
.admin-menu-toggle .menu-label{flex:1}
.admin-menu-toggle .menu-chevron{font-size:17px;color:#9ca3af;transition:transform .18s}
.admin-menu-group.is-open .menu-chevron{transform:rotate(180deg)}
.admin-submenu{display:none;padding:2px 0 5px 31px}
.admin-menu-group.is-open .admin-submenu{display:flex;flex-direction:column;gap:2px}
.admin-submenu a{display:block;padding:8px 10px;border-left:2px solid #4b5563;border-radius:0 4px 4px 0;color:#aaa;font-size:12px;text-decoration:none}
.admin-submenu a:hover,.admin-submenu a.active{background:#343434;border-left-color:#2581b7;color:#fff}


.admin-submenu-disabled{display:flex;align-items:center;justify-content:space-between;gap:6px;padding:7px 10px 7px 12px;margin-left:0;border-left:2px solid #454545;color:#777;font-size:11px;line-height:1.35;cursor:not-allowed;opacity:.9}
.admin-submenu-disabled small{font-size:8px;text-transform:uppercase;letter-spacing:.05em;color:#8c8c8c;white-space:nowrap}
.admin-menu-toggle{min-height:38px}
.admin-menu-toggle .menu-label{text-transform:none}
.admin-menu-group.is-open>.admin-menu-toggle{background:#343434;color:#fff}
.admin-menu-group.is-open>.admin-menu-toggle .menu-chevron{transform:rotate(180deg)}
.admin-submenu{padding-bottom:6px}
@media(max-width:900px){.admin-sidebar{overflow-y:auto;overscroll-behavior:contain}.admin-menu-toggle{min-height:42px}}


/* ResellNom unified UI system — navy, cyan, white and slate */
:root,
:root[data-theme=light]{
 --bg:#f3f7fb!important;--surface:#ffffff!important;--surface-2:#f7fafc!important;
 --text:#142338!important;--muted:#64748b!important;--border:#e2eaf2!important;
 --brand:#0891b2!important;--brand-dark:#0e7490!important;--soft:#e6f7fb!important;
 --danger:#b42318!important;--success:#15803d!important;--shadow:0 8px 24px rgba(15,35,60,.055)!important;
 color-scheme:light;
}
:root[data-theme=dark]{
 --bg:#0b1422!important;--surface:#111e30!important;--surface-2:#17263a!important;
 --text:#e7eff8!important;--muted:#9aacc1!important;--border:#293b52!important;
 --brand:#22b8d2!important;--brand-dark:#0891b2!important;--soft:#123244!important;
 --danger:#fda29b!important;--success:#75e0a7!important;--shadow:0 8px 24px rgba(0,0,0,.22)!important;
 color-scheme:dark;
}
body{background:var(--bg)!important;color:var(--text)!important}
a{color:var(--brand)}
h1,h2,h3,h4,h5{color:var(--text)}
.card,.admin-content .card,.client-panel,.whmcs-panel,.right-widget{
 background:var(--surface)!important;color:var(--text)!important;border:1px solid var(--border)!important;
 border-radius:14px!important;box-shadow:var(--shadow)!important;
}
.btn{background:var(--brand)!important;border-color:var(--brand)!important;color:#fff!important;border-radius:9px!important}
.btn:hover{background:var(--brand-dark)!important;border-color:var(--brand-dark)!important}
.btn-light,.btn-outline-primary,.btn-outline-secondary{background:var(--soft)!important;color:var(--brand)!important;border-color:var(--border)!important}
.field,.form-control,.form-select{background:var(--surface)!important;color:var(--text)!important;border:1px solid var(--border)!important;border-radius:9px!important}
.table{color:var(--text)!important}.table thead th,.admin-content .table thead th{background:var(--surface-2)!important;color:var(--muted)!important;border-color:var(--border)!important}
.table td,.table th{border-color:var(--border)!important}.table tbody tr:hover{background:var(--surface-2)!important}
.alert{border-radius:10px!important}
/* Admin: clean white sidebar and compact SaaS topbar */
.admin-shell{background:var(--bg)!important}
.admin-sidebar{background:var(--surface)!important;color:var(--text)!important;border-right:1px solid var(--border)!important;box-shadow:2px 0 14px rgba(15,35,60,.025)!important}
.admin-logo{color:#10243b!important}
.admin-logo-mark:before{background:var(--brand)!important;color:#fff!important}
.admin-side-label{color:#8a9aab!important}
.admin-nav a{color:#52657b!important;border-radius:9px!important}
.admin-nav a:hover,.admin-nav a.active{background:var(--soft)!important;color:var(--brand-dark)!important}
.admin-nav a.active{box-shadow:inset 3px 0 var(--brand)!important}
.admin-submenu a{color:var(--muted)!important}
.admin-submenu a.active{color:var(--brand-dark)!important;background:var(--soft)!important}
.admin-topbar{background:var(--surface)!important;color:var(--text)!important;border-bottom:1px solid var(--border)!important;box-shadow:0 2px 10px rgba(15,35,60,.025)!important}
.admin-topbar-title{color:var(--text)!important}
.admin-topbar-meta{color:var(--muted)!important}
.admin-topbar .theme-toggle{color:var(--text)!important;border:1px solid var(--border)!important;background:var(--surface-2)!important}
.admin-topbar .btn-light{background:var(--soft)!important;color:var(--brand-dark)!important;border-color:var(--border)!important}
.admin-content{color:var(--text)!important}
.admin-content .card{padding:20px!important}
.admin-content .table-responsive{border-color:var(--border)!important}
.admin-content .status{border-radius:99px!important}
/* Client portal: same ResellNom identity, with a white navigation rail */
.client-shell{background:var(--bg)!important;color:var(--text)!important}
.client-sidebar{background:var(--surface)!important;color:var(--text)!important;border-right:1px solid var(--border)!important;box-shadow:2px 0 14px rgba(15,35,60,.025)!important}
.client-brand{color:#10243b!important}
.client-brand-mark{background:linear-gradient(135deg,#0891b2,#155e75)!important;color:white!important}
.client-side-caption{color:#8a9aab!important}
.client-side-nav a{color:#53677e!important;border-radius:9px!important}
.client-side-nav a:hover,.client-side-nav a.active{background:var(--soft)!important;color:var(--brand-dark)!important}
.client-main,.client-main-content{background:var(--bg)!important;color:var(--text)!important}
.client-topbar{background:var(--surface)!important;border-color:var(--border)!important}
.client-top-links a,.client-top-user{color:var(--text)!important}
.client-top-links a:hover,.client-top-icon{color:var(--brand-dark)!important}
.client-avatar{background:var(--brand)!important;color:#fff!important}
.client-mobile-menu{background:var(--surface)!important;color:var(--text)!important;border-color:var(--border)!important}
.client-dash{color:var(--text)!important}
.client-welcome h1,.client-stat strong,.client-panel-head h2,.client-service-main strong,.client-account-row strong{color:var(--text)!important}
.client-welcome p,.client-stat span,.client-service-main small,.client-service-due,.client-account-row span{color:var(--muted)!important}
.client-stat,.client-panel{background:var(--surface)!important;border-color:var(--border)!important;box-shadow:var(--shadow)!important;border-radius:14px!important}
.client-stat:nth-child(n){background:var(--surface)!important}
.client-stat-icon,.client-stat:nth-child(n) .client-stat-icon,.client-panel-icon,.client-service-icon{background:var(--soft)!important;color:var(--brand-dark)!important}
.client-stat a,.client-stat:nth-child(n) a,.client-panel-head>a{color:var(--brand-dark)!important}
.client-service,.client-manage{background:var(--surface)!important;border-color:var(--border)!important;color:var(--text)!important}
.client-outline{background:var(--soft)!important;border-color:var(--border)!important;color:var(--brand-dark)!important}
.client-quick a,.client-quick a:nth-child(n){background:var(--soft)!important;border-color:var(--border)!important;color:var(--brand-dark)!important}
.client-invoices th{background:var(--surface-2)!important;color:var(--muted)!important}
.client-invoices td{background:var(--surface)!important;color:var(--text)!important;border-color:var(--border)!important}
.client-invoices a{color:var(--brand-dark)!important}
.client-dash .table-responsive{border-color:var(--border)!important}
.client-order{background:var(--brand)!important;border-color:var(--brand)!important;color:#fff!important}
.whmcs-heading p,.whmcs-kicker,.whmcs-footnote,.automation-grid small,.billing-grid small,.activity-counts small{color:var(--muted)!important}
.whmcs-kpi{border-radius:12px!important;box-shadow:var(--shadow)!important}
.whmcs-panel header,.right-widget header{border-color:var(--brand)!important;color:var(--brand-dark)!important}
.whmcs-panel header span{color:var(--muted)!important}
.whmcs-panel .table thead th{background:var(--surface-2)!important}
.whmcs-panel .table tbody tr:hover{background:var(--surface-2)!important}
.right-widget a{color:var(--text)!important}
@media(max-width:900px){
 .admin-sidebar,.client-sidebar{box-shadow:12px 0 35px rgba(0,0,0,.12)!important}
 .admin-shell.sidebar-open .admin-sidebar,.client-shell.client-sidebar-open .client-sidebar{border-right:1px solid var(--border)!important}
}


/* Client portal reference implementation: HostMDN-style clean hosting panel */
.client-shell{
 --portal-accent:#2785b8;--portal-accent-soft:#e8f3fb;
 display:grid!important;grid-template-columns:234px minmax(0,1fr)!important;
 min-height:100vh;background:#f5f6f7!important;color:#343b40!important;
}
.client-sidebar{
 position:sticky!important;top:0!important;height:100vh!important;min-height:100vh!important;
 width:auto!important;padding:0 14px 24px!important;background:#fff!important;
 color:#59636b!important;border-right:1px solid #e3e6e8!important;box-shadow:none!important;
}
.client-brand{
 height:66px!important;padding:0 14px!important;margin:0 -14px 0!important;
 border-bottom:1px solid #e5e7e9!important;color:#36a65a!important;
 font-size:23px!important;font-weight:850!important;letter-spacing:-.8px!important;
}
.client-brand small{color:#77818a!important}
.client-brand-mark{display:none!important}
.client-side-caption{
 display:block!important;padding:17px 13px 9px!important;color:#8b9399!important;
 font-size:11px!important;letter-spacing:.04em!important;text-transform:none!important;
}
.client-side-nav{gap:2px!important}
.client-side-nav a{
 min-height:38px!important;padding:9px 12px!important;border-radius:7px!important;
 color:#69737b!important;font-size:14px!important;font-weight:500!important;gap:11px!important;
}
.client-side-nav a:hover,.client-side-nav a.active{
 background:#e8f2fb!important;color:#3285b5!important;
}
.client-side-nav .client-nav-icon{width:19px!important;font-size:15px!important;color:inherit!important}
.client-main{min-width:0!important;background:#f5f6f7!important}
.client-topbar{
 position:sticky!important;top:0!important;z-index:20!important;height:66px!important;
 padding:0 24px!important;background:#fff!important;border-bottom:1px solid #e5e7e9!important;
 box-shadow:none!important;
}
.client-top-links{gap:20px!important}
.client-top-links a{color:#68727a!important;font-size:13px!important;font-weight:550!important}
.client-top-links a:hover{color:#2785b8!important}
.client-top-user{gap:13px!important;color:#46515a!important}
.client-top-icon{font-size:18px!important;color:#727b82!important}
.client-avatar{width:36px!important;height:36px!important;flex-basis:36px!important;background:#e8f1f7!important;color:#2785b8!important}
.client-main-content{
 width:100%!important;max-width:none!important;margin:0!important;
 padding:24px 22px!important;background:#f5f6f7!important;
}
.client-main-content>.alert{margin-bottom:16px!important}
.client-dash{max-width:none!important;color:#343b40!important}
.client-welcome{margin:0 0 18px!important}
.client-welcome h1{font-size:22px!important;font-weight:650!important;letter-spacing:-.02em!important;color:#252d33!important}
.client-welcome p{font-size:13px!important;color:#77818a!important}
.client-order{background:#29a75a!important;border-color:#29a75a!important;border-radius:5px!important;box-shadow:none!important}
.client-stats{gap:14px!important;margin-bottom:17px!important}
.client-stat,.client-stat:nth-child(n){
 min-height:112px!important;padding:16px!important;border:1px solid #e1e5e8!important;
 border-radius:6px!important;background:#fff!important;box-shadow:0 1px 2px rgba(0,0,0,.035)!important;
}
.client-stat-icon,.client-stat:nth-child(n) .client-stat-icon{
 width:43px!important;height:43px!important;flex-basis:43px!important;border-radius:7px!important;
 background:#edf5fa!important;color:#3988b4!important;font-size:20px!important;
}
.client-stat strong{font-size:22px!important;font-weight:700!important;color:#343b40!important}
.client-stat span{font-size:12px!important;color:#7a838a!important}
.client-stat a,.client-stat:nth-child(n) a{color:#2785b8!important;font-size:12px!important}
.client-columns{gap:15px!important}
.client-panel{
 margin-bottom:15px!important;padding:0!important;background:#fff!important;
 border:1px solid #e1e5e8!important;border-radius:6px!important;
 box-shadow:0 1px 2px rgba(0,0,0,.035)!important;overflow:hidden!important;
}
.client-panel-head{
 min-height:49px!important;padding:0 17px!important;margin:0!important;
 border-bottom:1px solid #e5e8ea!important;background:#fff!important;
}
.client-panel-head h2{font-size:15px!important;font-weight:650!important;color:#3d454b!important}
.client-panel-icon{background:transparent!important;color:#65727a!important;width:22px!important}
.client-panel-head>a{font-size:12px!important;color:#2785b8!important}
.client-service{
 margin:0 15px!important;padding:13px 5px!important;min-height:70px!important;
 border:0!important;border-bottom:1px solid #edf0f2!important;border-radius:0!important;
 background:#fff!important;
}
.client-service:last-child{border-bottom:0!important}
.client-service-icon{background:#f0f4f6!important;color:#6f7e87!important;border-radius:6px!important}
.client-service-main strong{font-size:13px!important;color:#39434a!important}
.client-service-main small,.client-service-due{font-size:11px!important;color:#7b858c!important}
.client-pill{background:#e3f5e9!important;color:#269653!important;border-radius:4px!important}
.client-manage{border:1px solid #8bb7cc!important;border-radius:4px!important;color:#3985a8!important;background:#fff!important}
.client-account-row{border-color:#edf0f2!important}
.client-outline{background:#fff!important;border:1px solid #8bb7cc!important;color:#2785b8!important;border-radius:5px!important}
.client-quick a,.client-quick a:nth-child(n){
 min-height:80px!important;border-radius:6px!important;background:#f8fafb!important;
 border:1px solid #e4e9ec!important;color:#3985a8!important;
}
.client-invoices th{background:#f4f6f8!important;color:#68747c!important;font-size:11px!important}
.client-invoices td{color:#4b555c!important;border-color:#e9edef!important}
.client-invoices a{color:#2785b8!important}
.client-dash .table-responsive{border:1px solid #e3e7e9!important;border-radius:5px!important}
.client-dash .status{border-radius:4px!important}
.client-empty{padding:22px!important;color:#7b858c!important}
.client-main-content .card{
 border:1px solid #e1e5e8!important;border-radius:6px!important;
 box-shadow:0 1px 2px rgba(0,0,0,.035)!important;background:#fff!important;
}
.client-main-content h1,.client-main-content h2,.client-main-content h3{color:#343d44}
.client-main-content .table thead th{background:#f4f6f8!important;color:#69747c!important}
.client-main-content .table td,.client-main-content .table th{border-color:#e6eaed!important}
.client-main-content .form-control,.client-main-content .form-select,.client-main-content .field{
 border-radius:4px!important;border-color:#dce2e6!important;background:#fff!important;color:#37434b!important;
}
.client-main-content .btn{border-radius:4px!important}
.client-main-content .btn-success{background:#29a75a!important;border-color:#29a75a!important}
@media(max-width:900px){
 .client-shell{grid-template-columns:1fr!important}
 .client-sidebar{position:fixed!important;left:-255px!important;top:0!important;width:234px!important;z-index:60!important;transition:left .2s!important}
 .client-shell.client-sidebar-open .client-sidebar{left:0!important}
 .client-topbar{height:58px!important;padding:0 13px!important}
 .client-main-content{padding:17px 13px!important}
 .client-top-links{gap:11px!important}
 .client-top-links a{font-size:12px!important}
}
@media(max-width:600px){
 .client-top-links a:nth-child(n+3){display:none!important}
 .client-stats{grid-template-columns:repeat(2,minmax(0,1fr))!important}
 .client-stat{align-items:flex-start!important;flex-direction:row!important}
 .client-stat-icon{width:37px!important;height:37px!important;flex-basis:37px!important}
 .client-columns{grid-template-columns:1fr!important}
 .client-service{flex-wrap:wrap!important}
 .client-service-due{margin-left:52px!important;min-width:auto!important}
 .client-main-content{padding:14px 10px!important}
}


/* Global page polish for every existing client-facing Blade screen */
:root{--rn-line:#e2e8ee;--rn-blue:#2785b8;--rn-green:#29a75a}
.client-main-content .rn-client-page,.client-main-content .rn-invoices,
.client-main-content .client-dash{width:100%;max-width:1500px;margin:0 auto}
.client-main-content .rn-client-page h1,.client-main-content .rn-invoices h1,
.client-main-content .client-welcome h1{font-size:22px;font-weight:650;letter-spacing:-.02em;color:var(--text)}
.client-main-content .rn-client-page .rn-panel,.client-main-content .rn-invoices .rn-panel{
 background:var(--surface)!important;border:1px solid var(--border)!important;
 border-radius:6px!important;padding:18px!important;box-shadow:0 1px 2px rgba(0,0,0,.035)!important;
}
.client-main-content .rn-client-page .rn-service{border-color:var(--border)!important}
.client-main-content .rn-client-page .rn-badge{border-radius:4px!important;background:#e3f5e9!important;color:#269653!important}
.client-main-content .rn-client-page a.rn-action,.client-main-content .rn-invoices .rn-pay{
 background:var(--brand)!important;border-radius:4px!important;color:#fff!important
}
.client-main-content .client-form-grid{
 display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:13px!important;
 align-items:center!important;padding:16px!important;
}
.client-main-content .client-form-grid>*{min-width:0!important}
.client-main-content .client-form-grid textarea{grid-column:1/-1}
.client-main-content .client-form-grid button{justify-self:start}
.client-main-content .client-panel>h2{font-size:15px!important;font-weight:650!important}
.client-main-content .client-panel>form{padding:12px 16px 16px}
.client-main-content .client-panel>form .field{margin:0}
.client-main-content .client-panel>form label{color:var(--muted)}
.client-main-content .client-panel>form .btn{margin-top:5px}
.client-main-content .client-panel>h1{font-size:27px!important;font-weight:750!important;padding:0 17px}
.client-main-content .client-panel>p{padding-left:17px;padding-right:17px}
.client-main-content .client-panel>.table-responsive{border:0!important;border-radius:0!important}
.client-main-content .client-panel>.table-responsive table{margin:0}
.client-main-content .client-panel>.table-responsive td,
.client-main-content .client-panel>.table-responsive th{padding:12px 14px}
.client-main-content .client-service .field{max-width:230px;min-width:130px}
.client-main-content .client-service form{margin-left:auto}
.client-main-content .client-service .btn{white-space:nowrap}
.client-main-content .client-service p{margin:8px 0 0;color:var(--muted)}
.client-main-content .client-welcome{align-items:center}
.client-main-content .client-welcome .btn{white-space:nowrap}
.client-main-content .client-panel .client-panel-head{margin:0!important}
.client-main-content .client-panel .client-panel-head+form{padding-top:16px}
.client-main-content .client-panel .client-panel-head+div{padding:0 16px 12px}
.client-main-content .client-panel .client-panel-head+div .table-responsive{border:0!important}
.client-main-content .client-panel .client-invoices{min-width:650px}
.client-main-content .client-panel .client-invoices td{white-space:normal}
.client-main-content .client-panel .client-invoices td:last-child{white-space:nowrap}
.client-main-content .card{padding:20px!important}
.client-main-content .card h1{font-size:23px!important;font-weight:700!important}
.client-main-content .card h2{font-size:17px!important}
.client-main-content .card .card-body{padding:18px!important}
.client-main-content .container{max-width:900px!important;margin:0 auto!important;padding:24px 0!important}
.client-main-content .container>.card{margin-bottom:14px}
.client-main-content .container .alert{border-radius:5px!important}
.client-main-content .container form.card{gap:14px!important}
.client-main-content .container .form-label{font-weight:650!important;color:var(--text)!important}
.client-main-content .container .form-control{min-height:41px!important}
.client-main-content .container textarea.form-control{min-height:82px}
.client-main-content .rn-invoices table{min-width:680px!important}
.client-main-content .rn-invoices th{background:var(--surface-2)!important;color:var(--muted)!important}
.client-main-content .rn-invoices td{border-color:var(--border)!important;color:var(--text)!important}
.client-main-content .rn-invoices .rn-panel{padding:0!important;overflow:hidden}
.client-main-content .rn-invoices .rn-panel .table-responsive{border:0!important}
.client-main-content .rn-invoices .rn-panel table th:first-child,
.client-main-content .rn-invoices .rn-panel table td:first-child{padding-left:17px}
.client-main-content .rn-invoices .rn-panel table th:last-child,
.client-main-content .rn-invoices .rn-panel table td:last-child{padding-right:17px}
/* Storefront and checkout */
.wrap:has(>.grid),.wrap:has(>h1){max-width:1240px!important}
.wrap>.grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr))!important;gap:18px!important}
.wrap>.grid>.card{padding:22px!important;border-radius:8px!important;border:1px solid var(--border)!important}
.wrap>.grid>.card h2{font-size:19px!important;font-weight:700!important}
.wrap>.grid>.card .btn{width:100%;margin-top:5px}
.wrap>h1{font-size:26px!important;font-weight:700!important}
.wrap>p.muted{font-size:13px}
.wrap>.card[style*="max-width"]{border-radius:8px!important;padding:25px!important}
.wrap>.card form .btn{min-width:150px}
.wrap>.card form .field{margin-bottom:3px}
.wrap>.card form .label{margin-top:14px}
.wrap>.card form .label:first-child{margin-top:0}
/* Authentication pages: uncluttered focused form surface */
body:has(.wrap>.card form[action*="login"]),
body:has(.wrap>.card form[action*="register"]){background:#f2f6f9!important}
.wrap>.card:has(form[action*="login"]),
.wrap>.card:has(form[action*="register"]){
 max-width:480px!important;margin:42px auto!important;padding:30px!important;
 border:1px solid #e1e8ed!important;border-radius:10px!important;
 box-shadow:0 12px 35px rgba(22,48,70,.08)!important;
}
.wrap>.card:has(form[action*="login"]) h1,
.wrap>.card:has(form[action*="register"]) h1{font-size:25px!important;font-weight:750!important}
.wrap>.card:has(form[action*="login"]) form>.btn,
.wrap>.card:has(form[action*="register"]) form>.btn{width:100%;margin-top:12px}
.wrap>.card:has(form[action*="register"]) .field{margin-bottom:2px}
/* Shared page titles, data grids, empty states and pagination */
.admin-content h1,.client-main-content h1{line-height:1.25}
.admin-page-heading p,.admin-content p.muted{color:var(--muted)}
.pagination{gap:5px!important}
.pagination a,.pagination span{border-radius:4px!important;border-color:var(--border)!important}
.pagination .active span{background:var(--brand)!important;border-color:var(--brand)!important}
.empty-state,.client-empty{color:var(--muted)}
.admin-content .stack>.field{min-width:180px}
.admin-content .card>.table-responsive{border:0!important;border-radius:0!important}
.admin-content .card>.table-responsive table{margin:0}
.admin-content .card>.table-responsive th:first-child,.admin-content .card>.table-responsive td:first-child{padding-left:17px}
.admin-content .card>.table-responsive th:last-child,.admin-content .card>.table-responsive td:last-child{padding-right:17px}
.admin-content .card>.table-responsive+.pagination,
.admin-content .card>.table-responsive+div{padding:0 16px 14px}
.admin-content .admin-page-heading h1{font-size:24px;font-weight:700}
.admin-content .admin-page-heading p{font-size:13px}
@media(max-width:650px){
 .client-main-content .client-form-grid{grid-template-columns:1fr!important;padding:12px!important}
 .client-main-content .client-form-grid textarea{grid-column:auto}
 .client-main-content .client-welcome{align-items:flex-start!important;flex-direction:column!important}
 .client-main-content .client-panel{margin-bottom:12px!important}
 .client-main-content .client-panel>form{padding:12px!important}
 .client-main-content .container{padding:12px 0!important}
 .wrap>.card:has(form[action*="login"]),.wrap>.card:has(form[action*="register"]){margin:18px auto!important;padding:20px!important}
 .admin-content .stack{align-items:stretch}
 .admin-content .stack>.field{min-width:0;width:100%}
}


/* FINAL CLIENT PORTAL VISUAL CORRECTION — match supplied HostMDN reference */
.client-shell{
 display:grid!important;
 grid-template-columns:clamp(230px,17vw,310px) minmax(0,1fr)!important;
 background:#f5f6f7!important;color:#343b40!important;
}
.client-sidebar{
 width:auto!important;min-width:0!important;height:100vh!important;min-height:100vh!important;
 position:sticky!important;top:0!important;overflow-y:auto!important;overflow-x:hidden!important;
 padding:0 14px 24px!important;background:#fff!important;color:#68727a!important;
 border-right:1px solid #e3e6e8!important;box-shadow:none!important;
 scrollbar-width:none!important;-ms-overflow-style:none!important;
}
.client-sidebar::-webkit-scrollbar{display:none!important;width:0!important;height:0!important}
.client-brand{
 display:flex!important;height:66px!important;min-height:66px!important;
 margin:0 -14px!important;padding:0 18px!important;
 border-bottom:1px solid #e5e7e9!important;color:#35a65a!important;
 font-size:24px!important;font-weight:850!important;letter-spacing:-.8px!important;
}
.client-brand small{color:#78828a!important;font-size:10px!important}
.client-brand-mark{display:none!important}
.client-side-caption{display:block!important;padding:17px 12px 8px!important;color:#92999e!important;font-size:11px!important;letter-spacing:.04em!important}
.client-side-nav{display:flex!important;flex-direction:column!important;gap:2px!important}
.client-side-nav a{
 display:flex!important;align-items:center!important;min-height:38px!important;
 padding:9px 12px!important;border-radius:7px!important;
 color:#68727a!important;font-size:14px!important;font-weight:500!important;
}
.client-side-nav a:hover,.client-side-nav a.active{background:#e8f2fb!important;color:#3285b5!important}
.client-side-nav .client-nav-icon{width:19px!important;flex:0 0 19px!important;color:inherit!important;font-size:15px!important}
.client-main{min-width:0!important;background:#f5f6f7!important}
.client-topbar{
 position:sticky!important;top:0!important;z-index:20!important;height:66px!important;
 padding:0 24px!important;background:#fff!important;border-bottom:1px solid #e5e7e9!important;
 box-shadow:none!important;
}
.client-top-links{display:flex!important;align-items:center!important;gap:22px!important}
.client-top-links a{color:#68727a!important;font-size:14px!important;font-weight:550!important}
.client-top-links a:hover{color:#2785b8!important}
.client-top-user{gap:13px!important;color:#46515a!important}
.client-top-icon{font-size:18px!important;color:#727b82!important}
.client-avatar{width:42px!important;height:42px!important;flex:0 0 42px!important;background:#e8f1f7!important;color:#2785b8!important}
.client-main-content{
 width:100%!important;max-width:none!important;margin:0!important;
 padding:24px 24px!important;background:#f5f6f7!important;color:#343b40!important;
}
.client-main-content h1,.client-main-content h2,.client-main-content h3,
.client-main-content .rn-client-page h1,.client-main-content .rn-invoices h1{
 color:#343b40!important;font-weight:600!important;letter-spacing:-.02em!important;
}
.client-main-content p,.client-main-content .muted,
.client-main-content .rn-client-page .rn-sub{color:#77818a!important}
.client-main-content .rn-client-page{max-width:none!important;margin:0!important;color:#343b40!important}
.client-main-content .rn-client-page h1{font-size:22px!important;margin:0 0 8px!important}
.client-main-content .rn-client-page>p{font-size:14px!important;margin:0 0 18px!important}
.client-main-content .rn-client-page .rn-panel{
 display:block!important;width:100%!important;min-height:110px!important;
 margin:0!important;padding:18px!important;background:#fff!important;
 color:#343b40!important;border:1px solid #e1e5e8!important;
 border-radius:6px!important;box-shadow:0 1px 2px rgba(0,0,0,.04)!important;
}
.client-main-content .rn-client-page .rn-panel>p,
.client-main-content .rn-client-page .rn-panel>.muted{
 color:#77818a!important;background:transparent!important;
 font-size:14px!important;line-height:1.6!important;margin:0!important;padding:0!important;
}
.client-main-content .rn-client-page .rn-service{border-color:#e6eaed!important}
.client-main-content .rn-client-page .rn-badge{background:#e3f5e9!important;color:#269653!important;border-radius:4px!important}
.client-main-content .rn-client-page a.rn-action{background:#29a75a!important;color:#fff!important;border-radius:4px!important}
.client-main-content .client-panel,.client-main-content .rn-invoices .rn-panel{
 background:#fff!important;color:#343b40!important;border:1px solid #e1e5e8!important;
 border-radius:6px!important;box-shadow:0 1px 2px rgba(0,0,0,.04)!important;
}
.client-main-content .client-panel-head h2{color:#3d454b!important}
.client-main-content .client-invoices th{background:#f4f6f8!important;color:#68747c!important}
.client-main-content .client-invoices td{color:#4b555c!important;border-color:#e9edef!important}
.client-main-content .field,.client-main-content .form-control,.client-main-content .form-select{
 background:#fff!important;color:#37434b!important;border:1px solid #dce2e6!important;border-radius:4px!important;
}
.client-main-content .btn{border-radius:4px!important}
.client-main-content .btn-success,.client-main-content .client-order{background:#29a75a!important;border-color:#29a75a!important;color:#fff!important}
@media(max-width:900px){
 .client-shell{grid-template-columns:1fr!important}
 .client-sidebar{position:fixed!important;left:-105%!important;top:0!important;width:min(310px,84vw)!important;z-index:60!important;transition:left .2s!important}
 .client-shell.client-sidebar-open .client-sidebar{left:0!important}
 .client-topbar{height:58px!important;padding:0 13px!important}
 .client-main-content{padding:17px 13px!important}
 .client-top-links{gap:11px!important}
 .client-top-links a{font-size:12px!important}
}
@media(max-width:600px){
 .client-top-links a:nth-child(n+3){display:none!important}
 .client-main-content{padding:15px 11px!important}
 .client-topbar{height:58px!important;padding:0 11px!important}
 .client-top-user{gap:7px!important}
}


/* ResellNom UI completion pass: admin, client subpages, storefront and auth */
:root{--rn-blue:#2581b7;--rn-green:#29a75a;--rn-line:#e1e6eb}
.admin-content{max-width:none!important;padding:25px 24px!important}
.admin-content .admin-page-heading{align-items:center!important;margin-bottom:20px!important}
.admin-content .admin-page-heading h1{font-size:24px!important;font-weight:650!important;margin:0 0 5px!important}
.admin-content .admin-page-heading p{font-size:13px!important;margin:0!important;color:#aeb9c5!important}
.admin-content .admin-page-heading>.status{margin-left:auto}
.admin-content>.card,.admin-content form.card,.admin-content section.card{
 background:#303030!important;border:1px solid #454545!important;border-radius:5px!important;
 box-shadow:0 2px 7px rgba(0,0,0,.13)!important;padding:18px!important;
}
.admin-content .table-responsive{border:0!important;border-radius:4px!important;overflow-x:auto!important}
.admin-content .table{min-width:650px!important;border-collapse:collapse!important}
.admin-content .table thead th{background:#292929!important;color:#aeb9c5!important;border-color:#414141!important;font-size:11px!important;letter-spacing:.04em!important;text-transform:uppercase!important}
.admin-content .table td{color:#ddd!important;border-color:#414141!important;padding:12px 13px!important}
.admin-content .table tbody tr:hover{background:#383838!important}
.admin-content .table .muted{color:#a6a6a6!important}
.admin-content .stack{gap:12px!important}
.admin-content .stack .label,.admin-content .label{color:#c8d0da!important}
.admin-content .field,.admin-content .form-control,.admin-content .form-select{
 min-height:39px!important;background:#383838!important;color:#eee!important;
 border:1px solid #505050!important;border-radius:4px!important;
}
.admin-content textarea.field,.admin-content textarea.form-control{min-height:95px!important}
.admin-content .btn{min-height:36px!important;border-radius:4px!important;font-weight:650!important}
.admin-content .btn-light,.admin-content .btn-outline-primary,.admin-content .btn-outline-secondary{
 background:#3a424c!important;color:#e5edf5!important;border-color:#56616d!important;
}
.admin-content .btn-success{background:#299b59!important;border-color:#299b59!important}
.admin-content h2{font-size:17px!important;font-weight:650!important}
.admin-content hr{border-color:#454545!important}
.admin-content code{color:#9fd5ff!important}
.admin-content .pagination{padding:15px 0 0!important}
.admin-content .pagination a,.admin-content .pagination span{background:#383838!important;color:#ddd!important;border-color:#505050!important;border-radius:4px!important}
.admin-content .pagination .active span{background:#2581b7!important;color:#fff!important;border-color:#2581b7!important}
.admin-content input[type=checkbox]{accent-color:#2581b7}
.admin-content .status{border-radius:3px!important}
.admin-content .status-active,.admin-content .status-approved,.admin-content .status-paid{background:#174b35!important;color:#8be0ae!important;border-color:#286747!important}
.admin-content .status-pending,.admin-content .status-unpaid,.admin-content .status-overdue{background:#55421c!important;color:#f4cf79!important;border-color:#78602b!important}
.admin-content .status-failed,.admin-content .status-rejected,.admin-content .status-suspended{background:#542b30!important;color:#ffb0b0!important;border-color:#754047!important}
.admin-content .grid>.card{min-width:0}
.admin-content .grid>.card h2{margin:8px 0 0;font-size:25px!important}
.admin-content .grid>.card .muted{color:#a6a6a6!important}
.admin-content .gateway-form{gap:13px!important}
.admin-content .gateway-form h2{border-bottom:1px solid #454545;padding-bottom:10px}
.admin-content .gateway-form .border{border-color:#505050!important}
.admin-content .review-form{min-width:155px}
.admin-content .admin-page-heading a:not(.btn){color:#7fc7f1}
.admin-content .server-edit-card,.admin-content .setup-card,.admin-content .sg-card,.admin-content .em-card{
 background:#303030!important;border-color:#454545!important;border-radius:5px!important;color:#ddd!important;
}
.admin-content .server-edit-head p,.admin-content .setup-head p,.admin-content .sg-head p,.admin-content .em-head p{color:#a6a6a6!important}
.admin-content .server-edit-note,.admin-content .setup-note,.admin-content .sg-meta,.admin-content .em-note{color:#a6a6a6!important}
.admin-content .server-edit-field label,.admin-content .setup-card label,.admin-content .sg-form label,.admin-content .em-card label{color:#c8d0da!important}
.admin-content .em-stat,.admin-content .sg-edit{background:#292929!important;border-color:#454545!important}
.admin-content .em-card h2,.admin-content .sg-card h2,.admin-content .setup-card h2{color:#e6e6e6!important}
.admin-content .whmcs-card,.admin-content .whmcs-stat{background:#303030!important;border-color:#454545!important;color:#ddd!important}
.admin-content .whmcs-table th{background:#292929!important;color:#aaa!important}
.admin-content .whmcs-table td{border-color:#414141!important;color:#ddd!important}
.admin-content .whmcs-btn{background:#383838!important;color:#eee!important;border-color:#505050!important}
.admin-content .whmcs-btn.primary{background:#2581b7!important;color:#fff!important;border-color:#2581b7!important}
/* Client account, domains, invoices, wallet, affiliates and tickets */
.client-main-content .client-dash{max-width:none!important}
.client-main-content .client-welcome h1{font-size:22px!important;font-weight:600!important;color:#343b40!important}
.client-main-content .client-welcome p{font-size:14px!important;color:#77818a!important}
.client-main-content .client-panel{
 background:#fff!important;border:1px solid #e1e5e8!important;border-radius:6px!important;
 box-shadow:0 1px 2px rgba(0,0,0,.04)!important;padding:17px!important;margin-bottom:16px!important;
}
.client-main-content .client-panel-head{border-bottom:1px solid #e9edef!important;padding-bottom:12px!important;margin-bottom:12px!important}
.client-main-content .client-panel-head h2{font-size:15px!important;font-weight:650!important;color:#3d454b!important}
.client-main-content .client-panel-icon{background:#edf5fa!important;color:#3988b4!important;border-radius:5px!important}
.client-main-content .client-form-grid{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:13px!important;padding:10px 0 0!important}
.client-main-content .client-form-grid>*{min-width:0!important}
.client-main-content .client-form-grid textarea{grid-column:1/-1!important}
.client-main-content .client-form-grid button{justify-self:start!important}
.client-main-content .client-service{border:0!important;border-bottom:1px solid #edf0f2!important;border-radius:0!important;background:#fff!important;padding:13px 4px!important}
.client-main-content .client-service:last-child{border-bottom:0!important}
.client-main-content .client-service-main strong{color:#39434a!important}
.client-main-content .client-service-main small,.client-main-content .client-service-due{color:#7b858c!important}
.client-main-content .client-account-row{border-color:#edf0f2!important}
.client-main-content .client-account-row span{color:#77818a!important}
.client-main-content .client-account-row strong{color:#39434a!important}
.client-main-content .client-outline{background:#fff!important;border:1px solid #8bb7cc!important;color:#2785b8!important;border-radius:4px!important}
.client-main-content .client-quick a,.client-main-content .client-quick a:nth-child(n){border-radius:5px!important}
.client-main-content .client-invoices{min-width:680px!important}
.client-main-content .client-invoices th{background:#f4f6f8!important;color:#68747c!important}
.client-main-content .client-invoices td{background:#fff!important;color:#4b555c!important;border-color:#e9edef!important}
.client-main-content .rn-invoices{max-width:none!important;color:#343b40!important}
.client-main-content .rn-invoices h1{font-size:22px!important;color:#343b40!important}
.client-main-content .rn-invoices>p{color:#77818a!important}
.client-main-content .rn-invoices .rn-panel{margin-top:14px!important;padding:0!important;overflow:hidden!important;background:#fff!important;border:1px solid #e1e5e8!important;border-radius:6px!important}
.client-main-content .rn-invoices table{min-width:680px!important}
.client-main-content .rn-invoices th{background:#f4f6f8!important;color:#68747c!important}
.client-main-content .rn-invoices td{color:#4b555c!important;border-color:#e9edef!important}
.client-main-content .rn-invoices .rn-pay{background:#29a75a!important;border-radius:4px!important}
.client-main-content .client-dash>.client-panel>h2{font-size:15px!important}
.client-main-content .client-dash>.client-panel>h1{font-size:25px!important;color:#343b40!important}
.client-main-content .client-dash .status{border-radius:4px!important}
.client-main-content .client-dash .table-responsive{border:1px solid #e3e7e9!important;border-radius:5px!important}
.client-main-content .client-dash .table{min-width:620px!important}
.client-main-content .client-dash .table th{background:#f4f6f8!important;color:#68747c!important}
.client-main-content .client-dash .table td{color:#4b555c!important;border-color:#e9edef!important}
.client-main-content .client-dash .field{margin:0!important}
.client-main-content .client-dash .btn{border-radius:4px!important}
.client-main-content .client-dash .client-order{background:#29a75a!important;border-color:#29a75a!important}
/* Public storefront and product cards */
body:has(.home-landing) .wrap,body:has(.home-landing) .container{width:100%!important;max-width:1240px!important}
.home-landing{max-width:1240px!important}
.home-hero{border-radius:8px!important}
.home-primary{background:#29a75a!important;color:#fff!important}
.home-secondary{border-radius:5px!important}
.home-service{border-radius:6px!important;box-shadow:0 2px 8px rgba(0,0,0,.045)!important}
body:has(.wrap>.grid) .wrap{max-width:1240px!important;margin:28px auto!important}
.wrap>h1{font-size:27px!important;font-weight:650!important}
.wrap>.grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,245px),1fr))!important;gap:17px!important;margin-top:18px!important}
.wrap>.grid>.card{border-radius:6px!important;border:1px solid #e1e5e8!important;box-shadow:0 2px 7px rgba(0,0,0,.045)!important;padding:20px!important}
.wrap>.grid>.card h2{font-size:18px!important;font-weight:700!important}
.wrap>.grid>.card .btn{width:100%!important;background:#29a75a!important;border-color:#29a75a!important;border-radius:4px!important}
.wrap>.grid>.card>div[style*="font-size:25px"]{font-size:24px!important;color:#263746!important}
.wrap>.card[style*="max-width"]{border-radius:7px!important;border:1px solid #e1e5e8!important;box-shadow:0 3px 15px rgba(0,0,0,.05)!important;padding:25px!important}
.wrap>.card[style*="max-width"] h1{font-size:24px!important;font-weight:700!important}
.wrap>.card[style*="max-width"] .btn{background:#29a75a!important;border-color:#29a75a!important;border-radius:4px!important}
body:has(.wrap>.card form[action*="login"]),body:has(.wrap>.card form[action*="register"]){background:#f3f5f6!important}
.wrap>.card:has(form[action*="login"]),.wrap>.card:has(form[action*="register"]){
 max-width:470px!important;margin:36px auto!important;padding:28px!important;
 border-radius:7px!important;border:1px solid #e1e5e8!important;
 box-shadow:0 5px 24px rgba(20,40,60,.07)!important;
}
.wrap>.card:has(form[action*="login"]) h1,.wrap>.card:has(form[action*="register"]) h1{font-size:25px!important;font-weight:700!important}
.wrap>.card:has(form[action*="login"]) .btn,.wrap>.card:has(form[action*="register"]) .btn{width:100%!important;background:#29a75a!important;border-color:#29a75a!important;border-radius:4px!important;margin-top:10px}
.wrap>.card:has(form[action*="login"]) .field,.wrap>.card:has(form[action*="register"]) .field{border-radius:4px!important}
.container.py-4{max-width:780px!important}
.container.py-4>.card{border:1px solid #e1e5e8!important;border-radius:6px!important;box-shadow:0 2px 8px rgba(0,0,0,.04)!important}
.container.py-4>.card .btn{background:#29a75a!important;border-color:#29a75a!important;border-radius:4px!important}
.container.py-4>.alert{border-radius:5px!important}
@media(max-width:850px){
 .admin-content{padding:18px 13px!important}
 .client-main-content .client-form-grid{grid-template-columns:1fr!important}
 .client-main-content .client-form-grid textarea{grid-column:auto!important}
}
@media(max-width:600px){
 .admin-content .admin-page-heading{align-items:flex-start!important;flex-direction:column!important}
 .admin-content>.card,.admin-content form.card,.admin-content section.card{padding:13px!important}
 .admin-content .stack{align-items:stretch!important}
 .admin-content .stack>*{max-width:100%}
 .client-main-content .client-welcome{align-items:flex-start!important;flex-direction:column!important}
 .client-main-content .client-panel{padding:13px!important}
 .wrap>.card:has(form[action*="login"]),.wrap>.card:has(form[action*="register"]){margin:18px auto!important;padding:20px!important}
}

</style>
</head>
<body>
@php($isAdminLayout = auth()->check() && in_array(auth()->user()->role, ['admin','staff'], true))
@if($isAdminLayout)
<div class="admin-shell" id="admin-shell">
 <aside class="admin-sidebar" aria-label="Administration navigation">
  <a class="admin-logo" href="{{ route('dashboard') }}"><span class="admin-logo-mark">R</span><span>ResellNom</span></a>
  <div class="admin-side-label">Workspace</div>
  <nav class="admin-nav" aria-label="Workspace">
   <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><span class="nav-icon">▦</span> Overview</a>
  </nav>

  <div class="admin-side-label">Management</div>
  <nav class="admin-nav" aria-label="Administration modules">
   <div class="admin-menu-group {{ request()->routeIs('admin.clients.*') ? 'is-open' : '' }}">
    <button type="button" class="admin-menu-toggle {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}" aria-expanded="{{ request()->routeIs('admin.clients.*') ? 'true' : 'false' }}"><span class="nav-icon">♙</span><span class="menu-label">Clients</span><span class="menu-chevron">⌄</span></button>
    <div class="admin-submenu"><a href="{{ route('admin.clients.index') }}" class="{{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">All Clients</a><span class="admin-submenu-disabled">Client Groups <small>Planned</small></span><span class="admin-submenu-disabled">Contacts <small>Planned</small></span></div>
   </div>

   <div class="admin-menu-group {{ request()->routeIs('admin.orders.*') ? 'is-open' : '' }}">
    <button type="button" class="admin-menu-toggle {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" aria-expanded="{{ request()->routeIs('admin.orders.*') ? 'true' : 'false' }}"><span class="nav-icon">🛒</span><span class="menu-label">Orders</span><span class="menu-chevron">⌄</span></button>
    <div class="admin-submenu"><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">All Orders</a><span class="admin-submenu-disabled">Pending Orders <small>Planned</small></span><span class="admin-submenu-disabled">Fraud Review <small>Planned</small></span></div>
   </div>

   <div class="admin-menu-group {{ request()->routeIs('admin.products.*','admin.payments.*','admin.payment-methods.*','admin.invoices.*','admin.transactions.*') ? 'is-open' : '' }}">
    <button type="button" class="admin-menu-toggle {{ request()->routeIs('admin.products.*','admin.payments.*','admin.payment-methods.*') ? 'active' : '' }}" aria-expanded="{{ request()->routeIs('admin.products.*','admin.payments.*','admin.payment-methods.*') ? 'true' : 'false' }}"><span class="nav-icon">▣</span><span class="menu-label">Billing & Commerce</span><span class="menu-chevron">⌄</span></button>
    <div class="admin-submenu">
     <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products & Services</a>
     <span class="admin-submenu-disabled">Product Groups <small>Planned</small></span>
     <span class="admin-submenu-disabled">Configurable Options <small>Planned</small></span>
     <span class="admin-submenu-disabled">Promotions & Coupons <small>Planned</small></span>
     <a href="{{ route('admin.invoices.index') }}" class="{{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">Invoices</a>
     <a href="{{ route('admin.transactions.index') }}" class="{{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">Transactions</a>
     @if(auth()->user()->role === 'admin')
     <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">Payment Review</a>
     <a href="{{ route('admin.payment-methods.index') }}" class="{{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}">Payment Gateways</a>
     @endif
    </div>
   </div>

   @if(auth()->user()->role === 'admin')
   <div class="admin-menu-group {{ request()->routeIs('admin.api-providers.*') ? 'is-open' : '' }}">
    <button type="button" class="admin-menu-toggle {{ request()->routeIs('admin.api-providers.*') ? 'active' : '' }}" aria-expanded="{{ request()->routeIs('admin.api-providers.*') ? 'true' : 'false' }}"><span class="nav-icon">🌐</span><span class="menu-label">Reseller APIs</span><span class="menu-chevron">⌄</span></button>
    <div class="admin-submenu"><a href="{{ route('admin.api-providers.index') }}" class="{{ request()->routeIs('admin.api-providers.*') ? 'active' : '' }}">API Providers</a></div>
   </div>
   @endif

   <div class="admin-menu-group">
    <button type="button" class="admin-menu-toggle" aria-expanded="false"><span class="nav-icon">🎧</span><span class="menu-label">Support</span><span class="menu-chevron">⌄</span></button>
    <div class="admin-submenu"><span class="admin-submenu-disabled">Support Tickets <small>Planned</small></span><span class="admin-submenu-disabled">Departments <small>Planned</small></span><span class="admin-submenu-disabled">Knowledgebase <small>Planned</small></span></div>
   </div>

   <div class="admin-menu-group">
    <button type="button" class="admin-menu-toggle {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" aria-expanded="{{ request()->routeIs('admin.reports.*') ? 'true' : 'false' }}"><span class="nav-icon">▥</span><span class="menu-label">Reports</span><span class="menu-chevron">⌄</span></button>
    <div class="admin-submenu"><a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">Income & Revenue</a><a href="{{ route('admin.reports.index') }}">Service Summary</a><span class="admin-submenu-disabled">Tax Reports <small>Planned</small></span></div>
   </div>

   <div class="admin-menu-group {{ request()->routeIs('admin.servers.*','admin.services.*') ? 'is-open' : '' }}">
    <button type="button" class="admin-menu-toggle {{ request()->routeIs('admin.servers.*','admin.services.*') ? 'active' : '' }}" aria-expanded="{{ request()->routeIs('admin.servers.*','admin.services.*') ? 'true' : 'false' }}"><span class="nav-icon">▤</span><span class="menu-label">Infrastructure</span><span class="menu-chevron">⌄</span></button>
    <div class="admin-submenu">
     @if(auth()->user()->role === 'admin')
     <a href="{{ route('admin.servers.index') }}" class="{{ request()->routeIs('admin.servers.*') ? 'active' : '' }}">Servers</a><a href="{{ route('admin.server-groups.index') }}" class="{{ request()->routeIs('admin.server-groups.*') ? 'active' : '' }}">Server Groups</a>
     @endif
     <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">All Services</a><span class="admin-submenu-disabled">Provisioning Modules <small>Planned</small></span><span class="admin-submenu-disabled">Server Usage <small>Planned</small></span></div>
   </div>

   <div class="admin-menu-group">
    <button type="button" class="admin-menu-toggle" aria-expanded="false"><span class="nav-icon">🧩</span><span class="menu-label">Addons</span><span class="menu-chevron">⌄</span></button>
    <div class="admin-submenu"><span class="admin-submenu-disabled">Module Manager <small>Planned</small></span><span class="admin-submenu-disabled">Payment Modules <small>Planned</small></span><span class="admin-submenu-disabled">Registrar Modules <small>Planned</small></span></div>
   </div>

   @if(auth()->user()->role === 'admin')
   <div class="admin-menu-group {{ request()->routeIs('admin.email-marketing.*') ? 'is-open' : '' }}">
    <button type="button" class="admin-menu-toggle {{ request()->routeIs('admin.email-marketing.*') ? 'active' : '' }}" aria-expanded="{{ request()->routeIs('admin.email-marketing.*') ? 'true' : 'false' }}"><span class="nav-icon">✉</span><span class="menu-label">Email Marketing</span><span class="menu-chevron">⌄</span></button>
    <div class="admin-submenu"><a href="{{ route('admin.email-marketing.index') }}" class="{{ request()->routeIs('admin.email-marketing.*') ? 'active' : '' }}">Campaigns</a></div>
   </div>
   <div class="admin-menu-group {{ request()->routeIs('admin.settings.company*') ? 'is-open' : '' }}">
    <button type="button" class="admin-menu-toggle {{ request()->routeIs('admin.settings.company*') ? 'active' : '' }}" aria-expanded="{{ request()->routeIs('admin.settings.company*') ? 'true' : 'false' }}"><span class="nav-icon">⚙</span><span class="menu-label">Configuration</span><span class="menu-chevron">⌄</span></button>
    <div class="admin-submenu"><a href="{{ route('admin.settings.company') }}" class="{{ request()->routeIs('admin.settings.company*') ? 'active' : '' }}">Company Setup & SMTP</a><span class="admin-submenu-disabled">Staff & Permissions <small>Planned</small></span><span class="admin-submenu-disabled">Automation Settings <small>Planned</small></span></div>
   </div>
   @endif
  </nav>

  <div class="admin-side-label">Client Portal Operations</div>
  <nav class="admin-nav" aria-label="Client portal operations">
   <a href="{{ route('admin.portal.tickets') }}">Support Ticket Queue</a>
   <a href="{{ route('admin.portal.deposits') }}">Wallet Deposit Review</a>
   <a href="{{ route('admin.portal.affiliates') }}">Affiliate Accounts</a>
   <a href="{{ route('admin.portal.commissions') }}">Affiliate Commissions</a>
  </nav>
  <div class="admin-side-label">Customer Area</div>
  <nav class="admin-nav" aria-label="Customer area">
   <a href="{{ route('products.index') }}"><span class="nav-icon">◫</span> View Client Portal</a>
  </nav>
  <div style="margin:26px 9px 0;padding:13px;border:1px solid #ffffff18;border-radius:10px;color:#91a2bb;font-size:11px;line-height:1.6">
   <strong style="color:#e5edf8">ResellNom Billing</strong><br>{{ config('platform.version', 'RN 1.0.1') }} · Administration
  </div>
 </aside>
 <section class="admin-main">
  <header class="admin-topbar">
   <div class="stack"><button type="button" class="admin-mobile-menu" onclick="document.getElementById('admin-shell').classList.toggle('sidebar-open')" aria-label="Toggle navigation">☰</button><span class="admin-topbar-title">@yield('title','Administration')</span></div>
   <div class="admin-topbar-meta"><span class="admin-user-label">{{ config('platform.version', 'RN 1.0.1') }} · {{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span><button class="theme-toggle" type="button" id="theme-toggle" aria-label="Toggle color theme">☾ Theme</button><form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-light btn-sm" type="submit">Logout</button></form></div>
  </header>
  <main class="admin-content">
   @if(session('status'))<div class="alert" role="status">{{ session('status') }}</div>@endif
   @if($errors->any())<div class="alert alert-danger" role="alert"><strong>Please check the following:</strong><ul style="margin:7px 0 0;padding-left:20px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
   @yield('content')
  </main>
 </section>
</div>
@elseif(auth()->check())
<style>
.client-shell{min-height:100vh;display:grid;grid-template-columns:250px minmax(0,1fr);background:#f5f6ff;color:#111827}.client-sidebar{background:linear-gradient(165deg,#17213e 0%,#17213e 62%,#4c1d95 100%);color:#e8edff;padding:22px 12px;min-height:100vh;position:sticky;top:0;height:100vh;overflow-y:auto}.client-brand{display:flex;align-items:center;gap:10px;padding:0 9px 32px;color:#fff;text-decoration:none;font-size:23px;font-weight:850;letter-spacing:-.7px}.client-brand-mark{width:39px;height:39px;border-radius:13px;background:linear-gradient(135deg,#8b5cf6,#4f46e5);display:grid;place-items:center;font-size:21px}.client-side-nav{display:flex;flex-direction:column;gap:5px}.client-side-nav a{display:flex;align-items:center;gap:12px;padding:13px 13px;border-radius:10px;color:#e0e7ff;text-decoration:none;font-size:14px;font-weight:600}.client-side-nav a:hover,.client-side-nav a.active{background:#4b2acb;color:#fff}.client-side-nav .client-nav-icon{width:20px;text-align:center;font-size:16px}.client-side-caption{padding:0 12px 12px;color:#aebbe0;font-size:11px}.client-main{min-width:0}.client-topbar{height:73px;background:#fff;border-bottom:1px solid #e8eaf4;display:flex;align-items:center;justify-content:space-between;padding:0 28px;gap:16px;position:sticky;top:0;z-index:20}.client-top-links{display:flex;align-items:center;gap:25px}.client-top-links a{color:#111827;text-decoration:none;font-weight:650;font-size:14px}.client-top-user{display:flex;align-items:center;gap:12px;color:#111827;font-size:13px}.client-avatar{width:42px;height:42px;border-radius:50%;background:#542bd8;color:white;display:grid;place-items:center;font-weight:800}.client-topbar form{margin:0}.client-topbar .btn{border-radius:8px;background:#f3f0ff;color:#4c1d95!important;border-color:#e5ddff}.client-main-content{padding:26px;max-width:1600px;margin:0 auto}.client-mobile-menu{display:none;background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:7px 10px;color:#17213e}.client-shell .alert{margin:0 0 16px}
@media(max-width:900px){.client-shell{grid-template-columns:1fr}.client-sidebar{position:fixed;z-index:50;left:-270px;top:0;width:250px;transition:left .2s;box-shadow:12px 0 35px #0003}.client-shell.client-sidebar-open .client-sidebar{left:0}.client-mobile-menu{display:inline-flex}.client-topbar{padding:0 15px}.client-top-links{gap:12px}.client-top-links a:nth-child(n+3){display:none}.client-main-content{padding:18px 14px}}
@media(max-width:520px){.client-top-user-label{display:none}.client-main-content{padding:15px 11px}.client-topbar{height:62px}}

/* ResellNom client portal visual refresh based on approved dashboard reference */
.client-shell{grid-template-columns:267px minmax(0,1fr);background:#f6f6ff}
.client-sidebar{background:linear-gradient(180deg,#17213e 0%,#17213e 67%,#4b1fb5 100%);padding:22px 11px}
.client-brand{padding-bottom:36px;font-size:24px}
.client-side-caption{display:none}
.client-side-nav{gap:5px}
.client-side-nav a{padding:13px 14px;border-radius:10px;font-size:15px}
.client-side-nav a.active,.client-side-nav a:hover{background:#4825c6}
.client-main-content{max-width:none;padding:28px 22px}
.client-topbar{height:73px;padding:0 28px;box-shadow:0 1px 5px rgba(25,25,60,.035)}
.client-top-links{gap:27px}
.client-top-links a{font-size:14px;font-weight:650;white-space:nowrap}
.client-top-links a:hover{color:#542bd8}
.client-top-user{gap:13px}
.client-top-icon{position:relative;color:#1e2b49;text-decoration:none;font-size:21px;padding:5px}
.client-avatar{width:43px;height:43px;font-size:15px;flex:0 0 43px}
.client-dash{max-width:1500px}
@media(max-width:1100px){.client-top-links{gap:14px}.client-top-links a{font-size:12px}}
@media(max-width:900px){.client-shell{grid-template-columns:1fr}.client-main-content{padding:18px 14px}.client-top-links{gap:12px}.client-top-links a:nth-child(n+4){display:none}}
@media(max-width:520px){.client-main-content{padding:15px 11px}.client-topbar{height:62px;padding:0 12px}.client-top-user{gap:7px}.client-top-icon{font-size:18px}}

</style>
<div class="client-shell" id="client-shell">
 <aside class="client-sidebar" aria-label="Client navigation">
  <a class="client-brand" href="{{ route('dashboard') }}"><span class="client-brand-mark">☁</span><span>ResellNom<small style="display:block;font-size:10px;font-weight:500;letter-spacing:.02em;color:#c4c9e8">Hosting · Domain · Server</small></span></a>
  <div class="client-side-caption">CLIENT ACCOUNT</div>
  <nav class="client-side-nav">
   <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><span class="client-nav-icon">⌂</span>Client Area</a>
   <a href="{{ route('client.services.index') }}"><span class="client-nav-icon">▤</span>My Services</a>
   <a href="{{ route('client.domains.index') }}"><span class="client-nav-icon">◎</span>Domains</a>
   <a href="{{ route('products.index') }}"><span class="client-nav-icon">◎</span>Order Services</a>
   <a href="{{ route('client.invoices.index') }}"><span class="client-nav-icon">▧</span>Billing &amp; Invoices</a>
   <a href="{{ route('client.tickets.index') }}"><span class="client-nav-icon">☏</span>Support Tickets</a>
   <a href="{{ route('client.affiliate') }}"><span class="client-nav-icon">♧</span>Affiliates</a>
   <a href="{{ route('client.wallet') }}"><span class="client-nav-icon">▣</span>Wallet</a>
   <a href="{{ route('client.account') }}" class="{{ request()->routeIs('client.account*') ? 'active' : '' }}"><span class="client-nav-icon">♙</span>Account Details</a>
  </nav>
  <div class="client-side-caption" style="margin-top:25px">ACCOUNT</div>
  <nav class="client-side-nav">
   <a href="{{ route('client.account') }}" class="{{ request()->routeIs('client.account*') ? 'active' : '' }}"><span class="client-nav-icon">⚙</span>Profile &amp; Settings</a>
   <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('client-logout-form').submit()"><span class="client-nav-icon">⇥</span>Logout</a>
  </nav>
  <form id="client-logout-form" method="post" action="{{ route('logout') }}" style="display:none">@csrf</form>
 </aside>
 <section class="client-main">
  <header class="client-topbar">
   <div class="stack"><button type="button" class="client-mobile-menu" onclick="document.getElementById('client-shell').classList.toggle('client-sidebar-open')" aria-label="Toggle client navigation">☰</button><nav class="client-top-links" aria-label="Client shortcuts"><a href="{{ route('dashboard') }}">Home</a><a href="{{ route('products.index') }}">Services⌄</a><a href="{{ route('client.domains.index') }}">Domains⌄</a><a href="{{ route('client.invoices.index') }}">Billing⌄</a><a href="{{ route('client.tickets.index') }}">Support⌄</a><a href="{{ route('client.affiliate') }}">Affiliates</a></nav></div>
   <div class="client-top-user"><a class="client-top-icon" href="{{ route('products.index') }}" aria-label="Place an order">🛒</a><a class="client-top-icon" href="{{ route('client.tickets.index') }}" aria-label="Notifications">♧</a><span class="client-avatar">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</span><a class="client-top-user-label" href="{{ route('client.account') }}" style="text-decoration:none;color:inherit"><strong>{{ auth()->user()->name }}</strong><br><span style="color:#64748b">Client Area⌄</span></a></div>
  </header>
  <main class="client-main-content">
   @if(session('status'))<div class="alert" role="status">{{ session('status') }}</div>@endif
   @if($errors->any())<div class="alert alert-danger" role="alert"><strong>Please check the following:</strong><ul style="margin:7px 0 0;padding-left:20px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
   @yield('content')
  </main>
 </section>
</div>
@else
<header class="top">
 <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('home') }}">Resell<span>Nom</span></a>
 <nav class="nav" aria-label="Main navigation">
  @guest<a href="{{ route('home') }}">Home</a>@endguest
  <a href="{{ route('products.index') }}">Services</a>
  @auth<a href="{{ route('dashboard') }}">Dashboard</a><button class="theme-toggle" type="button" id="theme-toggle" aria-label="Toggle color theme">☾ Theme</button><form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Logout</button></form>
  @else<a href="{{ route('login') }}">Login</a><a href="{{ route('register') }}">Create account</a><button class="theme-toggle" type="button" id="theme-toggle" aria-label="Toggle color theme">☾ Theme</button>@endauth
 </nav>
</header>
<main class="wrap">
 @if(session('status'))<div class="alert" role="status">{{ session('status') }}</div>@endif
 @if($errors->any())<div class="alert alert-danger" role="alert"><strong>Please check the following:</strong><ul style="margin:7px 0 0;padding-left:20px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 @yield('content')
</main>
@endif
<script>
(function(){
 const root=document.documentElement, key='resellnom-theme';
 let saved='light'; try{saved=localStorage.getItem(key)||'light'}catch(e){}
 root.dataset.theme=saved==='dark'?'dark':'light';

 document.querySelectorAll('.admin-menu-toggle').forEach((button,index)=>{
  const group=button.closest('.admin-menu-group');
  const submenu=group?.querySelector('.admin-submenu');
  if(!group||!submenu)return;
  const id='rn-admin-menu-'+index;
  submenu.id=id;
  button.setAttribute('aria-controls',id);
  button.addEventListener('click',()=>{
   const open=group.classList.toggle('is-open');
   button.setAttribute('aria-expanded',String(open));
  });
 });

 document.querySelectorAll('#theme-toggle').forEach(button=>{
  const update=()=>{button.textContent=root.dataset.theme==='dark'?'☀ Light':'☾ Dark';button.setAttribute('aria-pressed',String(root.dataset.theme==='dark'))};
  update();button.addEventListener('click',()=>{root.dataset.theme=root.dataset.theme==='dark'?'light':'dark';try{localStorage.setItem(key,root.dataset.theme)}catch(e){}update()});
 });
})();
</script>
</body></html>