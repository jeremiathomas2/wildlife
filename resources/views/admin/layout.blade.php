<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Safari Admin') · Tanzania Daily Tours & Safari</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
        :root{
            --sand-50:#FBF7EF;
            --sand-100:#F4ECDC;
            --sand-200:#E9DCC0;
            --coffee-900:#2A1B10;
            --coffee-800:#3B2718;
            --coffee-700:#4D3422;
            --coffee-500:#7A5C42;
            --coffee-300:#A98968;
            --terracotta-600:#C2592B;
            --terracotta-500:#D06B3A;
            --terracotta-100:#F6E1D3;
            --acacia-600:#5E6E3F;
            --acacia-500:#7A8450;
            --acacia-100:#E2E7D4;
            --gold-500:#D4A24C;
            --gold-100:#F7E9CB;
            --ink:#241408;
            --ink-soft:#6B5A48;
            --line:#E4D7C2;
            --white:#FFFFFF;
            --danger:#B33A3A;
            --danger-100:#F6DCDA;
            --success:#3F6B3F;
            --radius-sm:8px;
            --radius-md:14px;
            --radius-lg:20px;
            --shadow-sm:0 1px 2px rgba(42,27,16,.08);
            --shadow-md:0 8px 24px rgba(42,27,16,.10);
            --shadow-lg:0 20px 48px rgba(42,27,16,.18);
            --sidebar-w:264px;
            --sidebar-w-collapsed:76px;
            --topbar-h:72px;
        }

        *{box-sizing:border-box;}
        html,body{height:100%;}
        body{
            margin:0;
            font-family:'Raleway',sans-serif;
            background:var(--sand-50);
            color:var(--ink);
            -webkit-font-smoothing:antialiased;
            overflow-x:hidden;
        }
        ::selection{background:var(--terracotta-100);color:var(--coffee-900);}
        h1,h2,h3,h4{font-family:'Raleway',sans-serif;margin:0;color:var(--coffee-900);letter-spacing:-0.01em;}
        p{margin:0;}
        a{color:inherit;text-decoration:none;}
        button{font-family:inherit;cursor:pointer;}
        input,select,textarea{font-family:inherit;}
        .mono{font-family:'Raleway',sans-serif;}
        ::-webkit-scrollbar{width:9px;height:9px;}
        ::-webkit-scrollbar-track{background:transparent;}
        ::-webkit-scrollbar-thumb{background:var(--coffee-300);border-radius:10px;}
        ::-webkit-scrollbar-thumb:hover{background:var(--coffee-500);}


        /* Sidebar */
        .sidebar{
            position:fixed;top:0;left:0;bottom:0;width:var(--sidebar-w);z-index:200;
            background:var(--coffee-900);
            background-image:radial-gradient(circle at 0% 0%, rgba(212,162,76,.10), transparent 55%);
            display:flex;flex-direction:column;
            transition:width .25s ease, transform .25s ease;
            border-right:1px solid rgba(255,255,255,.06);
        }
        .sidebar.collapsed{width:var(--sidebar-w-collapsed);}
        .sb-brand{
            display:flex;align-items:center;gap:12px;padding:22px 20px;
            border-bottom:1px solid rgba(255,255,255,.08);min-height:var(--topbar-h);
        }
        .sb-mark{
            width:38px;height:38px;border-radius:10px;flex:none;
            background:linear-gradient(155deg,var(--terracotta-600),var(--gold-500));
            display:flex;align-items:center;justify-content:center;box-shadow:var(--shadow-sm);
        }
        .sb-mark svg{width:21px;height:21px;}
        .sb-brand-text{overflow:hidden;white-space:nowrap;}
        .sb-brand-text strong{display:block;color:#fff;font-family:'Raleway',sans-serif;font-size:15.5px;line-height:1.2;}
        .sb-brand-text span{display:block;color:var(--gold-500);font-size:11px;letter-spacing:.06em;text-transform:uppercase;font-weight:600;}
        .sidebar.collapsed .sb-brand-text{display:none;}
        .sb-nav{flex:1;overflow-y:auto;padding:16px 12px;}
        .sb-section-label{
            color:rgba(255,255,255,.32);font-size:10.5px;font-weight:700;letter-spacing:.09em;
            text-transform:uppercase;padding:14px 12px 8px;
        }
        .sidebar.collapsed .sb-section-label{display:none;}
        .sb-item{
            display:flex;align-items:center;gap:13px;padding:11px 12px;border-radius:10px;
            color:rgba(255,255,255,.62);font-size:14px;font-weight:500;margin-bottom:2px;
            position:relative;transition:background .15s,color .15s;white-space:nowrap;
        }
        .sb-item:hover{background:rgba(255,255,255,.06);color:#fff;}
        .sb-item.active{background:rgba(212,162,76,.16);color:var(--gold-500);}
        .sb-item.active::before{
            content:"";position:absolute;left:-12px;top:8px;bottom:8px;width:3px;border-radius:3px;
            background:var(--gold-500);
        }
        .sb-item svg{width:19px;height:19px;flex:none;}
        .sb-item .badge{
            margin-left:auto;background:var(--terracotta-600);color:#fff;font-size:11px;font-weight:700;
            padding:1px 7px;border-radius:20px;
        }
        .sidebar.collapsed .sb-item span:not(.badge){display:none;}
        .sidebar.collapsed .sb-item .badge{display:none;}
        .sidebar.collapsed .sb-item{justify-content:center;}
        .sb-drop{position:relative;}
        .sb-drop-toggle{width:100%;cursor:pointer;background:none;border:none;font-family:inherit;}
        .sb-drop-toggle .chev{margin-left:auto;opacity:.55;transition:transform .25s ease;width:15px;height:15px;flex:none;}
        .sb-drop.open .sb-drop-toggle .chev{transform:rotate(180deg);}
        .sb-drop-menu{display:none;margin:2px 0 4px;padding-left:12px;}
        .sb-drop.open .sb-drop-menu{display:block;}
        .sidebar.collapsed .sb-drop-menu{display:none;}
        .sb-drop-sub{display:flex;align-items:center;gap:9px;padding:9px 12px;border-radius:8px;margin-bottom:1px;color:rgba(255,255,255,.55);font-size:13px;font-weight:500;text-decoration:none;transition:background .15s ease,color .15s ease;}
        .sb-drop-sub:hover{color:#fff;background:rgba(255,255,255,.06);}
        .sb-drop-sub.active{color:var(--gold-500);background:rgba(212,162,76,.12);}
        .sb-drop-sub svg{width:14px;height:14px;flex:none;}
        .sb-footer{padding:14px 20px 20px;border-top:1px solid rgba(255,255,255,.08);}
        .sb-user{display:flex;align-items:center;gap:11px;}
        .sb-avatar{
            width:36px;height:36px;border-radius:50%;flex:none;
            background:linear-gradient(155deg,var(--acacia-500),var(--acacia-600));
            display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px;
        }
        .sb-user-text{overflow:hidden;white-space:nowrap;}
        .sb-user-text strong{display:block;color:#fff;font-size:13.5px;}
        .sb-user-text span{display:block;color:rgba(255,255,255,.5);font-size:11.5px;}
        .sidebar.collapsed .sb-user-text{display:none;}


        /* Main */
        .main{margin-left:var(--sidebar-w);transition:margin-left .25s ease;min-height:100vh;display:flex;flex-direction:column;}
        .sidebar.collapsed ~ .main{margin-left:var(--sidebar-w-collapsed);}
        .topbar{
            position:sticky;top:0;z-index:100;height:var(--topbar-h);
            background:rgba(251,247,239,.86);backdrop-filter:blur(10px);
            border-bottom:1px solid var(--line);
            display:flex;align-items:center;gap:16px;padding:0 28px;
        }
        .tb-toggle{
            width:38px;height:38px;border-radius:10px;border:1.5px solid var(--line);background:var(--white);
            display:flex;align-items:center;justify-content:center;flex:none;
        }
        .tb-toggle svg{width:18px;height:18px;color:var(--coffee-700);}
        .tb-toggle:hover{background:var(--sand-100);}
        .tb-search{
            flex:1;max-width:420px;display:flex;align-items:center;gap:10px;
            background:var(--white);border:1.5px solid var(--line);border-radius:11px;padding:9px 14px;
        }
        .tb-search svg{width:17px;height:17px;color:var(--ink-soft);flex:none;}
        .tb-search input{border:none;outline:none;background:transparent;font-size:14px;width:100%;color:var(--ink);}
        .tb-right{margin-left:auto;display:flex;align-items:center;gap:10px;}
        .tb-iconbtn{
            width:40px;height:40px;border-radius:11px;border:1.5px solid var(--line);background:var(--white);
            display:flex;align-items:center;justify-content:center;position:relative;color:var(--coffee-700);
        }
        .tb-iconbtn:hover{background:var(--sand-100);}
        .tb-iconbtn svg{width:18px;height:18px;}
        .tb-dot{
            position:absolute;top:7px;right:7px;width:8px;height:8px;border-radius:50%;
            background:var(--terracotta-600);border:2px solid var(--sand-50);
        }
        .tb-live{
            display:flex;align-items:center;gap:7px;background:var(--acacia-100);color:var(--acacia-600);
            padding:7px 13px;border-radius:20px;font-size:12.5px;font-weight:700;
        }
        .tb-live::before{
            content:"";width:7px;height:7px;border-radius:50%;background:var(--acacia-600);box-shadow:0 0 0 0 rgba(94,110,63,.5);animation:pulse 2s infinite;
        }
        .tb-profile-wrap{position:relative;}
        .tb-profile{display:flex;align-items:center;gap:10px;padding:4px 10px 4px 4px;border-radius:12px;border:1.5px solid var(--line);background:var(--white);text-decoration:none;color:inherit;cursor:pointer;font:inherit;}
        .tb-profile:hover{background:var(--sand-100);}
        .tb-profile-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(155deg,var(--acacia-500),var(--acacia-600));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:12px;flex:none;}
        .tb-profile-text{display:flex;flex-direction:column;line-height:1.2;text-align:left;}
        .tb-profile-text strong{font-size:12.5px;color:var(--coffee-900);}
        .tb-profile-text span{font-size:11px;color:var(--ink-soft);}
        .tb-profile-caret{width:14px;height:14px;color:var(--ink-soft);flex:none;}
        .tb-profile-menu{position:absolute;right:0;top:calc(100% + 8px);min-width:240px;background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow-lg);padding:8px;display:none;z-index:400;}
        .tb-profile-menu.show{display:block;}
        .tb-profile-menu-head{padding:10px 12px 12px;border-bottom:1px solid var(--line);margin-bottom:6px;}
        .tb-profile-menu-head strong{display:block;font-size:13.5px;color:var(--coffee-900);}
        .tb-profile-menu-head span{display:block;font-size:12px;color:var(--ink-soft);margin-top:2px;word-break:break-word;}
        .tb-profile-item{display:flex;align-items:center;gap:10px;width:100%;padding:10px 12px;border-radius:10px;color:var(--coffee-700);font-size:13.5px;font-weight:600;text-decoration:none;background:none;border:none;cursor:pointer;font-family:inherit;text-align:left;}
        .tb-profile-item:hover{background:var(--sand-100);color:var(--coffee-900);}
        .tb-profile-item svg{width:16px;height:16px;flex:none;}
        .tb-profile-item.danger{color:var(--danger);}
        .tb-profile-item.danger:hover{background:var(--danger-100);}
        .tb-profile-divider{height:1px;background:var(--line);margin:6px 0;}
        @keyframes pulse{
            0%{box-shadow:0 0 0 0 rgba(94,110,63,.45);}
            70%{box-shadow:0 0 0 7px rgba(94,110,63,0);}
            100%{box-shadow:0 0 0 0 rgba(94,110,63,0);}
        }
        .view-wrap{padding:28px;flex:1;}
        .view{display:none;animation:fadeUp .35s ease;}
        .view.active{display:block;}
        @keyframes fadeUp{from{opacity:0;transform:translateY(8px);}to{opacity:1;transform:translateY(0);}}
        .view-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:24px;flex-wrap:wrap;}
        .view-head h2{font-size:27px;}
        .view-head .sub{color:var(--ink-soft);font-size:14px;margin-top:5px;}
        .view-actions{display:flex;gap:10px;flex-wrap:wrap;}


        /* Stats */
        .stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:24px;}
        .stat-card{
            background:var(--white);border:1px solid var(--line);border-radius:var(--radius-md);
            padding:20px 20px 18px;box-shadow:var(--shadow-sm);position:relative;overflow:hidden;
        }
        .stat-card::after{content:"";position:absolute;right:-20px;top:-20px;width:90px;height:90px;border-radius:50%;background:var(--stat-tint,var(--terracotta-100));opacity:.5;}
        .stat-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
        .stat-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;background:var(--stat-tint,var(--terracotta-100));color:var(--stat-fg,var(--terracotta-600));position:relative;}
        .stat-icon svg{width:20px;height:20px;}
        .stat-trend{font-size:12px;font-weight:700;padding:3px 8px;border-radius:20px;}
        .stat-trend.up{color:var(--success);background:var(--acacia-100);}
        .stat-trend.down{color:var(--danger);background:var(--danger-100);}
        .stat-trend.flat{color:var(--ink-soft);background:var(--sand-100);}
        .stat-value{font-family:'Raleway',sans-serif;font-size:30px;color:var(--coffee-900);position:relative;}
        .stat-label{font-size:13px;color:var(--ink-soft);margin-top:4px;position:relative;}

        .panel-grid{display:grid;grid-template-columns:1.55fr 1fr;gap:18px;margin-bottom:24px;}
        .panel{background:var(--white);border:1px solid var(--line);border-radius:var(--radius-md);box-shadow:var(--shadow-sm);overflow:hidden;}
        .panel-head{display:flex;align-items:center;justify-content:space-between;padding:18px 20px 14px;border-bottom:1px solid var(--line);}
        .panel-head h3{font-size:16.5px;}
        .panel-head .panel-sub{display:block;font-size:11.5px;color:var(--ink-soft);margin-top:3px;}
        .panel-head .link{font-size:12.5px;font-weight:700;color:var(--terracotta-600);cursor:pointer;}
        .panel-head .link.trend-up{color:var(--success);cursor:default;}
        .panel-head .link.trend-down{color:var(--danger);cursor:default;}
        .panel-head .link.trend-flat{color:var(--ink-soft);cursor:default;}
        .panel-body{padding:18px 20px 20px;}

        /* Bar Chart */
        .bars{display:flex;align-items:flex-end;gap:10px;height:170px;padding-top:22px;}
        .bar-col{flex:1;display:flex;flex-direction:column;align-items:center;gap:8px;height:100%;justify-content:flex-end;}
        .bar{
            width:100%;max-width:30px;border-radius:6px 6px 2px 2px;
            background:linear-gradient(180deg,var(--terracotta-500),var(--terracotta-600));
            transition:height .6s cubic-bezier(.2,.8,.2,1);position:relative;
        }
        .bar::after{content:attr(data-value);position:absolute;left:50%;top:-18px;transform:translateX(-50%);font-size:11px;font-weight:700;color:var(--coffee-900);}
        .bar-col:nth-child(even) .bar{background:linear-gradient(180deg,var(--gold-500),#bb8636);}
        .bar-col.is-current .bar{box-shadow:0 0 0 3px rgba(212,162,76,.28);}
        .bar-label{font-size:11px;color:var(--ink-soft);font-weight:600;}
        .chart-empty{display:flex;align-items:center;justify-content:center;height:148px;border:1px dashed var(--line);border-radius:var(--radius-md);font-size:13px;color:var(--ink-soft);}

        .donut-wrap{display:flex;align-items:center;gap:18px;}
        .donut-total{font-size:22px;font-weight:800;fill:var(--coffee-900);}
        .donut-caption{font-size:9px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;fill:var(--ink-soft);}
        .legend{display:flex;flex-direction:column;gap:10px;flex:1;}
        .legend-item{display:flex;align-items:center;gap:9px;font-size:13px;}
        .legend-dot{width:10px;height:10px;border-radius:3px;flex:none;}
        .legend-item b{margin-left:auto;color:var(--coffee-900);white-space:nowrap;}
        .legend-item b small{font-weight:600;color:var(--ink-soft);}
        .legend-item.is-empty{opacity:.55;}

        .activity-list{display:flex;flex-direction:column;gap:3px;}
        .activity-row{display:flex;gap:12px;padding:11px 0;border-bottom:1px dashed var(--line);}
        .activity-row:last-child{border-bottom:none;}
        .activity-ico{width:34px;height:34px;border-radius:9px;flex:none;display:flex;align-items:center;justify-content:center;background:var(--sand-100);color:var(--coffee-700);}
        .activity-ico svg{width:16px;height:16px;}
        .activity-text{font-size:13.5px;line-height:1.4;}
        .activity-text b{color:var(--coffee-900);}
        .activity-time{font-size:11.5px;color:var(--ink-soft);margin-top:2px;}


        /* Tables */
        .table-card{background:var(--white);border:1px solid var(--line);border-radius:var(--radius-md);box-shadow:var(--shadow-sm);overflow:hidden;}
        .table-toolbar{display:flex;align-items:center;gap:10px;padding:16px 18px;border-bottom:1px solid var(--line);flex-wrap:wrap;}
        .chip-filters{display:flex;gap:8px;flex-wrap:wrap;}
        .chip{padding:7px 14px;border-radius:20px;font-size:12.5px;font-weight:600;background:var(--sand-100);color:var(--coffee-700);border:1px solid transparent;cursor:pointer;display:inline-flex;align-items:center;text-decoration:none;}
        .chip-count{margin-left:6px;font-size:11px;opacity:.7;}
        .chip.active{background:var(--coffee-900);color:#fff;}
        .table-search{display:flex;align-items:center;gap:8px;background:var(--sand-50);border:1.5px solid var(--line);border-radius:10px;padding:8px 12px;margin-left:auto;min-width:200px;}
        .table-search svg{width:15px;height:15px;color:var(--ink-soft);}
        .table-search input{border:none;background:transparent;outline:none;font-size:13.5px;width:100%;}
        .table-scroll{overflow-x:auto;}
        .table-pager{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 18px;border-top:1px solid var(--line);flex-wrap:wrap;}
        .pager-pages{display:flex;gap:6px;align-items:center;flex-wrap:wrap;}
        .pager-pages a,.pager-pages span.page{min-width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;padding:0 8px;border:1px solid var(--line);border-radius:8px;font-size:12.5px;font-weight:600;color:var(--coffee-700);text-decoration:none;background:var(--white);}
        .pager-pages a:hover{border-color:var(--gold-500);color:var(--terracotta-600);}
        .pager-pages span.active{background:var(--coffee-900);color:#fff;border-color:var(--coffee-900);}
        table{width:100%;border-collapse:collapse;min-width:680px;}
        thead th{
            text-align:left;font-size:11.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-soft);
            padding:12px 18px;border-bottom:1px solid var(--line);background:var(--sand-50);font-weight:700;white-space:nowrap;
        }
        tbody td{padding:14px 18px;border-bottom:1px solid var(--line);font-size:13.5px;color:var(--coffee-900);}
        tbody tr:last-child td{border-bottom:none;}
        .table-pagination{padding:16px 18px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:center;gap:8px;}
        .table-pagination a,.table-pagination span{padding:8px 14px;border-radius:8px;font-size:12.5px;font-weight:600;border:1px solid var(--line);background:var(--white);color:var(--coffee-700);text-decoration:none;transition:all .2s;}
        .table-pagination a:hover{background:var(--sand-100);border-color:var(--coffee-300);}
        .table-pagination .active{background:var(--coffee-900);color:#fff;border-color:var(--coffee-900);}
        .table-pagination .disabled{opacity:.5;cursor:not-allowed;}
        tbody tr{transition:background .12s;}
        tbody tr:hover{background:var(--sand-50);}
        .cell-main{display:flex;align-items:center;gap:11px;}
        .thumb{width:42px;height:42px;border-radius:9px;object-fit:cover;flex:none;background:var(--sand-200);}
        .cell-title{font-weight:600;color:var(--coffee-900);}
        .cell-sub{font-size:12px;color:var(--ink-soft);margin-top:1px;}
        .tag{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11.5px;font-weight:700;white-space:nowrap;}
        .tag-green{background:var(--acacia-100);color:var(--acacia-600);}
        .tag-gold{background:var(--gold-100);color:#8a6418;}
        .tag-red{background:var(--danger-100);color:var(--danger);}
        .tag-grey{background:var(--sand-200);color:var(--ink-soft);}
        .tag-terracotta{background:var(--terracotta-100);color:var(--terracotta-600);}
        .row-actions{display:flex;gap:6px;justify-content:flex-end;}
        .row-actions button{width:32px;height:32px;border-radius:8px;border:1px solid var(--line);background:var(--white);display:flex;align-items:center;justify-content:center;color:var(--coffee-700);}
        .row-actions button:hover{background:var(--sand-100);}
        .row-actions button svg{width:14.5px;height:14.5px;}
        .row-actions .danger:hover{background:var(--danger-100);color:var(--danger);border-color:var(--danger-100);}
        .row-actions .warn:hover{background:var(--gold-100);color:#8a6418;border-color:var(--gold-100);}
        .pwd-wrap{position:relative;}
        .pwd-wrap input{padding-right:42px;}
        .pwd-toggle{position:absolute;right:4px;top:50%;transform:translateY(-50%);width:32px;height:32px;border:none;background:transparent;cursor:pointer;font-size:14px;opacity:.7;border-radius:8px;}
        .pwd-toggle:hover{opacity:1;background:var(--sand-200);}
        .input-icon-wrap{position:relative;}
        .input-icon-wrap .input-icon{position:absolute;left:14px;top:0;bottom:0;margin:auto 0;width:16px;height:16px;color:var(--coffee-300);pointer-events:none;}
        .field .input-icon-wrap input,.field .input-icon-wrap textarea{padding-left:42px;}
        .settings-section{display:flex;align-items:center;gap:9px;margin:24px 0 4px;padding-top:8px;}
        .settings-section:first-of-type{margin-top:0;padding-top:0;}
        .settings-section::before{content:'';width:22px;height:3px;border-radius:2px;background:var(--gold-500);flex:none;}
        .settings-section h4{margin:0;font-size:12.5px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--coffee-700);}
        .empty-state{padding:60px 20px;text-align:center;color:var(--ink-soft);}
        .empty-state svg{width:46px;height:46px;color:var(--coffee-300);margin-bottom:12px;}
        .empty-state h4{margin-bottom:5px;color:var(--coffee-800);}
        .empty-state p{font-size:13.5px;}


        /* Buttons */
        .btn{
            display:inline-flex;align-items:center;justify-content:center;gap:8px;
            padding:12px 20px;border-radius:var(--radius-sm);border:none;
            font-weight:600;font-size:14.5px;transition:transform .12s, box-shadow .12s, background .15s;
        }
        .btn:active{transform:translateY(1px);}
        .btn-primary{background:var(--terracotta-600);color:#fff;box-shadow:0 6px 16px rgba(194,89,43,.32);}
        .btn-primary:hover{background:var(--terracotta-500);}
        .btn-ghost{background:transparent;color:var(--coffee-700);border:1.5px solid var(--line);}
        .btn-ghost:hover{background:var(--sand-100);}
        .btn-soft{background:var(--sand-100);color:var(--coffee-800);}
        .btn-soft:hover{background:var(--sand-200);}
        .btn-danger{background:var(--danger-100);color:var(--danger);}
        .btn-danger:hover{background:#efc6c2;}
        .btn-sm{padding:8px 13px;font-size:13px;}


        /* Gallery */
        .gallery-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:16px;}
        .gallery-card{position:relative;border-radius:var(--radius-md);overflow:hidden;aspect-ratio:1/1;box-shadow:var(--shadow-sm);border:1px solid var(--line);background:var(--sand-200);}
        .gallery-card img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .35s;}
        .gallery-card:hover img{transform:scale(1.06);}
        .gallery-overlay{
            position:absolute;inset:0;background:linear-gradient(180deg,rgba(36,20,8,0) 45%,rgba(36,20,8,.82));
            display:flex;flex-direction:column;justify-content:flex-end;padding:12px;opacity:0;transition:opacity .2s;
        }
        .gallery-card:hover .gallery-overlay{opacity:1;}
        .gallery-cap{color:#fff;font-size:12.5px;font-weight:600;margin-bottom:8px;line-height:1.3;}
        .gallery-actions{display:flex;gap:6px;}
        .gallery-actions button{flex:1;padding:6px;border-radius:7px;border:none;background:rgba(255,255,255,.18);color:#fff;backdrop-filter:blur(4px);font-size:11.5px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:5px;}
        .gallery-actions button:hover{background:rgba(255,255,255,.3);}
        .gallery-badge{position:absolute;top:10px;left:10px;background:rgba(36,20,8,.65);color:#fff;font-size:10.5px;font-weight:700;padding:4px 9px;border-radius:20px;text-transform:uppercase;letter-spacing:.04em;backdrop-filter:blur(4px);}
        .add-tile{
            border:2px dashed var(--coffee-300);border-radius:var(--radius-md);aspect-ratio:1/1;
            display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;color:var(--coffee-500);
            background:var(--sand-100);font-size:12.5px;font-weight:600;cursor:pointer;
        }
        .add-tile:hover{background:var(--sand-200);border-color:var(--terracotta-500);color:var(--terracotta-600);}
        .add-tile svg{width:26px;height:26px;}


        /* Reviews */
        .review-card{display:flex;gap:14px;background:var(--white);border:1px solid var(--line);border-radius:var(--radius-md);padding:18px;box-shadow:var(--shadow-sm);margin-bottom:14px;}
        .review-avatar{width:44px;height:44px;border-radius:50%;flex:none;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:15px;background:linear-gradient(155deg,var(--terracotta-600),var(--gold-500));}
        .review-top{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:4px;flex-wrap:wrap;}
        .review-name{font-weight:700;color:var(--coffee-900);font-size:14.5px;}
        .review-tour{font-size:12px;color:var(--ink-soft);margin-top:1px;}
        .review-text{font-size:13.8px;color:var(--coffee-800);line-height:1.55;margin:8px 0 10px;}
        .review-actions{display:flex;gap:8px;}


        /* Messages */
        .msg-layout{display:grid;grid-template-columns:340px 1fr;gap:18px;align-items:start;}
        .msg-list{background:var(--white);border:1px solid var(--line);border-radius:var(--radius-md);overflow:hidden;box-shadow:var(--shadow-sm);}
        .msg-item{display:flex;gap:11px;padding:14px 16px;border-bottom:1px solid var(--line);cursor:pointer;position:relative;}
        .msg-item:hover{background:var(--sand-50);}
        .msg-item.active{background:var(--terracotta-100);}
        .msg-item.unread::before{content:"";position:absolute;left:6px;top:50%;transform:translateY(-50%);width:7px;height:7px;border-radius:50%;background:var(--terracotta-600);}
        .msg-item-name{font-weight:700;font-size:13.5px;color:var(--coffee-900);}
        .msg-item-prev{font-size:12px;color:var(--ink-soft);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:230px;}
        .msg-item-time{font-size:10.5px;color:var(--ink-soft);margin-left:auto;flex:none;}
        .msg-detail{background:var(--white);border:1px solid var(--line);border-radius:var(--radius-md);box-shadow:var(--shadow-sm);padding:24px;min-height:420px;display:flex;flex-direction:column;}
        .msg-detail-head{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:1px solid var(--line);padding-bottom:16px;margin-bottom:16px;}
        .msg-detail-body{font-size:14.5px;line-height:1.7;color:var(--coffee-800);flex:1;}
        .msg-detail-foot{display:flex;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid var(--line);}


        /* Settings */
        .settings-grid{display:grid;grid-template-columns:240px 1fr;gap:24px;align-items:start;}
        .settings-grid-single{grid-template-columns:1fr;}
        .settings-nav{display:flex;flex-direction:column;gap:3px;background:var(--white);border:1px solid var(--line);border-radius:var(--radius-md);padding:10px;box-shadow:var(--shadow-sm);}
        .settings-nav button{
            display:flex;align-items:center;gap:10px;text-align:left;padding:11px 13px;border-radius:9px;border:none;background:transparent;
            font-size:13.8px;font-weight:600;color:var(--coffee-700);cursor:pointer;
        }
        .settings-nav button.active{background:var(--sand-100);color:var(--terracotta-600);}
        .settings-nav button svg{width:17px;height:17px;}
        .settings-panel{background:var(--white);border:1px solid var(--line);border-radius:var(--radius-md);box-shadow:var(--shadow-sm);padding:26px;}
        .settings-panel h3{font-size:17px;margin-bottom:18px;}
        .settings-pane{display:none;}
        .settings-pane.active{display:block;}
        .field{margin-bottom:16px;}
        .field label{display:block;font-size:12.5px;font-weight:600;color:var(--coffee-700);margin-bottom:7px;text-transform:uppercase;letter-spacing:.04em;}
        .field input,.field select,.field textarea{
            width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:var(--radius-sm);
            background:var(--white);font-size:14.5px;color:var(--ink);transition:border-color .15s, box-shadow .15s;
        }
        .field input:focus,.field select:focus,.field textarea:focus{
            outline:none;border-color:var(--terracotta-500);box-shadow:0 0 0 3px var(--terracotta-100);
        }
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .toggle-row{display:flex;align-items:center;justify-content:space-between;padding:14px 0;border-bottom:1px solid var(--line);}
        .toggle-row:last-child{border-bottom:none;}
        .toggle-text strong{display:block;font-size:14px;color:var(--coffee-900);margin-bottom:2px;}
        .toggle-text span{font-size:12.5px;color:var(--ink-soft);}
        .switch{width:42px;height:24px;border-radius:20px;background:var(--sand-200);position:relative;flex:none;border:none;cursor:pointer;transition:background .2s;}
        .switch::after{content:"";position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.25);transition:transform .2s;}
        .switch.on{background:var(--acacia-500);}
        .switch.on::after{transform:translateX(18px);}


        /* Modal */
        .modal-backdrop{
            position:fixed;inset:0;background:rgba(36,20,8,.5);backdrop-filter:blur(2px);
            display:none;align-items:flex-start;justify-content:center;z-index:400;padding:40px 20px;overflow-y:auto;
        }
        .modal-backdrop.show{display:flex;}
        .modal{
            background:var(--sand-50);border-radius:var(--radius-lg);width:100%;max-width:560px;
            box-shadow:var(--shadow-lg);animation:riseIn .3s cubic-bezier(.2,.8,.2,1);margin:auto;
        }
        @keyframes riseIn{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);}}
        .modal-head{display:flex;align-items:center;justify-content:space-between;padding:22px 24px;border-bottom:1px solid var(--line);}
        .modal-head h3{font-size:19px;}
        .modal-close{width:34px;height:34px;border-radius:9px;border:1px solid var(--line);background:var(--white);display:flex;align-items:center;justify-content:center;}
        .modal-body{padding:22px 24px;max-height:60vh;overflow-y:auto;}
        .modal-foot{display:flex;justify-content:flex-end;gap:10px;padding:18px 24px;border-top:1px solid var(--line);}


        /* Toast — centered system cards */
        #toastHost{position:fixed;inset:0;z-index:600;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;padding:24px;pointer-events:none;}
        .toast{
            pointer-events:auto;background:var(--white);color:var(--coffee-900);border:1px solid var(--line);
            border-radius:18px;box-shadow:0 26px 60px -20px rgba(36,20,8,.38);
            display:flex;align-items:center;gap:14px;padding:16px 18px;
            width:min(420px,calc(100vw - 32px));animation:toastPop .4s cubic-bezier(.2,.9,.25,1.15);
        }
        .toast.is-leaving{animation:toastOut .26s ease forwards;}
        .toast-icon{width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex:none;background:var(--acacia-100);color:var(--acacia-600);}
        .toast-icon svg{width:23px;height:23px;}
        .toast.error .toast-icon{background:var(--danger-100);color:var(--danger);}
        .toast.info .toast-icon{background:var(--terracotta-100);color:var(--terracotta-600);}
        .toast.success .toast-icon svg path{stroke-dasharray:30;stroke-dashoffset:30;animation:drawTick .45s .12s ease-out forwards;}
        .toast.error .toast-icon svg{animation:iconShake .45s ease;}
        .toast-copy{min-width:0;flex:1;}
        .toast-title{font-size:14px;font-weight:800;line-height:1.2;}
        .toast-desc{font-size:12.5px;color:var(--ink-soft);line-height:1.5;margin-top:3px;overflow-wrap:anywhere;}
        .toast-close{width:26px;height:26px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex:none;color:var(--ink-soft);font-size:17px;line-height:1;}
        .toast-close:hover{background:var(--sand-100);color:var(--coffee-900);}
        @keyframes toastPop{from{opacity:0;transform:translateY(16px) scale(.94);}to{opacity:1;transform:none;}}
        @keyframes toastOut{to{opacity:0;transform:translateY(-10px) scale(.96);}}
        @keyframes drawTick{to{stroke-dashoffset:0;}}
        @keyframes iconShake{0%,100%{transform:rotate(0);}25%{transform:rotate(-9deg);}50%{transform:rotate(9deg);}75%{transform:rotate(-4deg);}}

        /* Confirm dialog — replaces native window.confirm */
        .confirm-backdrop{position:fixed;inset:0;z-index:650;background:rgba(36,20,8,.55);backdrop-filter:blur(3px);display:flex;align-items:center;justify-content:center;padding:20px;animation:confirmFade .2s ease;}
        .confirm-card{background:var(--white);border-radius:20px;box-shadow:0 30px 80px -20px rgba(36,20,8,.45);width:min(420px,100%);padding:24px;animation:toastPop .3s cubic-bezier(.2,.9,.25,1.15);}
        .confirm-icon{width:46px;height:46px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:var(--danger-100);color:var(--danger);margin-bottom:16px;}
        .confirm-icon svg{width:23px;height:23px;}
        .confirm-title{font-size:18px;font-weight:800;color:var(--coffee-900);}
        .confirm-desc{font-size:13px;color:var(--ink-soft);line-height:1.6;margin-top:6px;overflow-wrap:anywhere;}
        .confirm-type{margin-top:16px;}
        .confirm-type label{display:block;font-size:12px;font-weight:700;color:var(--coffee-700);margin-bottom:7px;}
        .confirm-type input{width:100%;padding:11px 12px;border:1px solid var(--line);border-radius:10px;background:var(--sand-50);color:var(--coffee-900);font-size:13px;letter-spacing:.04em;}
        .confirm-type input:focus{outline:none;border-color:var(--acacia-600);box-shadow:0 0 0 3px rgba(63,107,63,.12);}
        .confirm-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:22px;}
        .confirm-actions .btn:disabled{opacity:.45;cursor:not-allowed;box-shadow:none;}
        @keyframes confirmFade{from{opacity:0;}to{opacity:1;}}


        /* Responsive */
        .mobile-overlay{position:fixed;inset:0;background:rgba(36,20,8,.45);z-index:190;display:none;}
        .mobile-overlay.show{display:block;}
        @media (max-width:1180px){
            .stat-grid{grid-template-columns:repeat(2,1fr);}
            .panel-grid{grid-template-columns:1fr;}
            .settings-grid{grid-template-columns:1fr;}
            .msg-layout{grid-template-columns:1fr;}
        }
        @media (max-width:900px){
            .sidebar{transform:translateX(-100%);width:var(--sidebar-w);z-index:300;}
            .sidebar.mobile-open{transform:translateX(0);}
            .main{margin-left:0 !important;}
            .tb-search{display:none;}
        }
        @media (max-width:640px){
            .stat-grid{grid-template-columns:1fr;}
            .view-wrap{padding:16px;}
            .topbar{padding:0 14px;gap:10px;}
            .form-row{grid-template-columns:1fr;}
            .tb-live span{display:none;}
            .tb-profile-text{display:none;}
            .view-head h2{font-size:22px;}
        }
        @media (prefers-reduced-motion:reduce){
            *{animation-duration:.001ms !important;transition-duration:.001ms !important;}
        }
    </style>
    <script>
        (function () {
            const toastSeen = new Set();
            const icons = {
                success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>',
                error: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 8v5"></path><path d="M12 16.5h.01"></path></svg>',
                info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 11v5"></path><path d="M12 8h.01"></path></svg>'
            };
            const titles = { success: 'Success', error: 'Something went wrong', info: 'Notice' };

            function escapeHtml(value) {
                return String(value == null ? '' : value)
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
            }

            window.toast = function (message, type, title) {
                const kind = type === 'success' || type === 'error' ? type : 'info';
                const payload = (message && typeof message === 'object') ? message : { description: message };
                const heading = title || payload.title || titles[kind];
                const description = payload.description || '';
                const key = kind + '|' + heading + '|' + description;
                if (toastSeen.has(key)) return;
                toastSeen.add(key);

                let host = document.getElementById('toastHost');
                if (!host) {
                    host = document.createElement('div');
                    host.id = 'toastHost';
                    (document.body || document.documentElement).appendChild(host);
                }

                const el = document.createElement('div');
                el.className = 'toast ' + kind;
                el.setAttribute('role', kind === 'error' ? 'alert' : 'status');
                el.innerHTML =
                    '<div class="toast-icon">' + icons[kind] + '</div>' +
                    '<div class="toast-copy"><div class="toast-title">' + escapeHtml(heading) + '</div>' +
                    '<div class="toast-desc">' + escapeHtml(description) + '</div></div>' +
                    '<button type="button" class="toast-close" aria-label="Dismiss">&times;</button>';

                host.appendChild(el);
                let done = false;
                function dismiss() {
                    if (done) return;
                    done = true;
                    el.classList.add('is-leaving');
                    setTimeout(function () { el.remove(); toastSeen.delete(key); }, 260);
                }
                el.querySelector('.toast-close').addEventListener('click', dismiss);
                setTimeout(dismiss, 4200);
            };

            const trashIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v5"></path><path d="M14 11v5"></path></svg>';

            window.confirmAction = function (message, options) {
                return new Promise(function (resolve) {
                    const opts = (options && typeof options === 'object') ? options : {};
                    const payload = (message && typeof message === 'object') ? message : {};
                    const description = payload.description || (typeof message === 'string' ? message : '');
                    const title = opts.title || payload.title || 'Confirm delete';
                    const confirmLabel = opts.confirmLabel || 'Confirm delete';
                    const cancelLabel = opts.cancelLabel || 'Cancel';
                    const requireType = opts.requireType !== false;

                    const backdrop = document.createElement('div');
                    backdrop.className = 'confirm-backdrop';
                    backdrop.setAttribute('role', 'dialog');
                    backdrop.setAttribute('aria-modal', 'true');
                    backdrop.innerHTML =
                        '<div class="confirm-card">' +
                            '<div class="confirm-icon">' + trashIcon + '</div>' +
                            '<div class="confirm-title">' + escapeHtml(title) + '</div>' +
                            '<div class="confirm-desc">' + escapeHtml(description) + '</div>' +
                            (requireType ?
                                '<div class="confirm-type">' +
                                    '<label for="confirmTyped">Type <strong>DELETE</strong> to confirm this action</label>' +
                                    '<input type="text" id="confirmTyped" autocomplete="off" spellcheck="false" placeholder="DELETE">' +
                                '</div>' : '') +
                            '<div class="confirm-actions">' +
                                '<button type="button" class="btn btn-ghost" data-confirm-cancel>' + escapeHtml(cancelLabel) + '</button>' +
                                '<button type="button" class="btn btn-danger" data-confirm-ok' + (requireType ? ' disabled' : '') + '>' + escapeHtml(confirmLabel) + '</button>' +
                            '</div>' +
                        '</div>';

                    (document.body || document.documentElement).appendChild(backdrop);

                    const okButton = backdrop.querySelector('[data-confirm-ok]');
                    const typed = backdrop.querySelector('#confirmTyped');
                    function canConfirm() {
                        return !requireType || (typed && typed.value.trim() === 'DELETE');
                    }
                    if (typed) {
                        typed.addEventListener('input', function () { okButton.disabled = !canConfirm(); });
                    }

                    let settled = false;
                    function finish(result) {
                        if (settled || !canConfirm()) return;
                        settled = true;
                        document.removeEventListener('keydown', onKeydown);
                        backdrop.remove();
                        resolve(result);
                        if (result && typeof opts.onConfirm === 'function') opts.onConfirm();
                    }
                    function onKeydown(e) {
                        if (e.key === 'Escape') finish(false);
                        if (e.key === 'Enter' && canConfirm()) finish(true);
                    }

                    backdrop.querySelector('[data-confirm-cancel]').addEventListener('click', function () {
                        if (settled) return;
                        settled = true;
                        document.removeEventListener('keydown', onKeydown);
                        backdrop.remove();
                        resolve(false);
                    });
                    okButton.addEventListener('click', function () { finish(true); });
                    backdrop.addEventListener('click', function (e) {
                        if (e.target === backdrop) {
                            if (settled) return;
                            settled = true;
                            document.removeEventListener('keydown', onKeydown);
                            backdrop.remove();
                            resolve(false);
                        }
                    });
                    document.addEventListener('keydown', onKeydown);
                    (typed || okButton).focus();
                });
            };

            window.confirmFormSubmit = function (event, message, options) {
                if (event && typeof event.preventDefault === 'function') event.preventDefault();
                const form = event && event.target ? event.target : null;
                confirmAction(message, options).then(function (ok) {
                    if (ok && form) form.submit();
                });
                return false;
            };

            @if(session('success'))
                toast(@json(session('success')), 'success');
            @endif
            @if(session('error'))
                toast(@json(session('error')), 'error');
            @endif
        })();
    </script>
</head>
<body>
    <div id="app" class="show">
        <div class="mobile-overlay" id="mobileOverlay" onclick="closeMobileSidebar()"></div>
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sb-brand">
                <img src="https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_200/v1782890324/safari-logo-white_bexcal.png" alt="Tanzania Daily Tours & Safari" style="width: 38px; height: 38px; border-radius: 10px; flex: none;">
                <div class="sb-brand-text">
                    <strong>Tanzania Daily</strong>
                    <span>Tours & Safari · CMS</span>
                </div>
            </div>
            <nav class="sb-nav">
                <div class="sb-section-label">Overview</div>
                <a href="{{ route('admin.dashboard') }}" class="sb-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="9" rx="1.5"></rect>
                        <rect x="14" y="3" width="7" height="5" rx="1.5"></rect>
                        <rect x="14" y="12" width="7" height="9" rx="1.5"></rect>
                        <rect x="3" y="16" width="7" height="5" rx="1.5"></rect>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <div class="sb-section-label">Content</div>
                <a href="{{ route('admin.content') }}" class="sb-item {{ request()->routeIs('admin.content') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M4 12h16M4 18h10"></path>
                    </svg>
                    <span>Site Content</span>
                </a>
                <a href="{{ route('admin.destinations') }}" class="sb-item {{ request()->routeIs('admin.destinations') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 11 12 4l9 7"></path>
                        <path d="M5 10v10h14V10"></path>
                        <path d="M9 20v-6h6v6"></path>
                    </svg>
                    <span>Destinations</span>
                    <span class="badge" id="navDestCount">{{ $destCount ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.gallery') }}" class="sb-item {{ request()->routeIs('admin.gallery') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.8"></circle>
                        <path d="m21 15-5-5L5 21"></path>
                    </svg>
                    <span>Gallery</span>
                </a>
                <a href="{{ route('admin.reviews') }}" class="sb-item {{ request()->routeIs('admin.reviews') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2.5 15.1 9 22 10 17 15 18.2 22 12 18.6 5.8 22 7 15 2 10 8.9 9"></polygon>
                    </svg>
                    <span>Reviews</span>
                    <span class="badge" id="navReviewCount">{{ $reviewCount ?? 0 }}</span>
                </a>
                <div class="sb-section-label">Operations</div>
                <a href="{{ route('admin.bookings') }}" class="sb-item {{ request()->routeIs('admin.bookings') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                        <path d="M16 2v4M8 2v4M3 9h18"></path>
                        <path d="m9 14 2 2 4-4"></path>
                    </svg>
                    <span>Bookings</span>
                    <span class="badge" id="navBookingCount">{{ $bookingCount ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.payments') }}" class="sb-item {{ request()->routeIs('admin.payments') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <line x1="2" y1="10" x2="22" y2="10"></line>
                    </svg>
                    <span>Payments</span>
                    <span class="badge" id="navPaymentCount">{{ $paymentCount ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.messages') }}" class="sb-item {{ request()->routeIs('admin.messages') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"></path>
                    </svg>
                    <span>Messages</span>
                    <span class="badge" id="navMsgCount">{{ $msgCount ?? 0 }}</span>
                </a>
                <div class="sb-section-label">System</div>
                <div class="sb-drop {{ request()->routeIs('admin.settings') ? 'open' : '' }}">
                    <button type="button" class="sb-item sb-drop-toggle {{ request()->routeIs('admin.settings') ? 'active' : '' }}" onclick="toggleSbDrop(this)">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1.04 1.56V21a2 2 0 0 1-4 0v-.09A1.7 1.7 0 0 0 9 19.4a1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.7 1.7 0 0 0 4.6 15a1.7 1.7 0 0 0-1.56-1.04H3a2 2 0 0 1 0-4h.09A1.7 1.7 0 0 0 4.6 9a1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1.04-1.56V3a2 2 0 0 1 4 0v.09A1.7 1.7 0 0 0 15 4.6a1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.7 1.7 0 0 0 19.4 9a1.7 1.7 0 0 0 1.56 1.04H21a2 2 0 0 1 0 4h-.09A1.7 1.7 0 0 0 19.4 15Z"></path>
                        </svg>
                        <span>Site Settings</span>
                        <svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <div class="sb-drop-menu">
                        <a href="{{ route('admin.settings', ['pane' => 'general']) }}" class="sb-drop-sub {{ (!request()->has('pane') || request()->query('pane') === 'general') && request()->routeIs('admin.settings') ? 'active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                <rect x="9" y="9" width="6" height="6"></rect>
                            </svg>
                            General
                        </a>
                        <a href="{{ route('admin.settings', ['pane' => 'brand']) }}" class="sb-drop-sub {{ request()->query('pane') === 'brand' ? 'active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="13.5" cy="6.5" r=".5"></circle>
                                <circle cx="17.5" cy="10.5" r=".5"></circle>
                                <circle cx="8.5" cy="7.5" r=".5"></circle>
                                <circle cx="6.5" cy="12.5" r=".5"></circle>
                                <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C22 6.012 17.461 2 12 2Z"></path>
                            </svg>
                            Brand & Colors
                        </a>
                        <a href="{{ route('admin.settings', ['pane' => 'contact']) }}" class="sb-drop-sub {{ request()->query('pane') === 'contact' ? 'active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z"></path>
                            </svg>
                            Contact & Social
                        </a>
                        <a href="{{ route('admin.settings', ['pane' => 'notifications']) }}" class="sb-drop-sub {{ request()->query('pane') === 'notifications' ? 'active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                            </svg>
                            Notifications
                        </a>
                        <a href="{{ route('admin.users') }}" class="sb-drop-sub {{ request()->routeIs('admin.users', 'admin.users.show') ? 'active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            Admin Users
                        </a>
                        <a href="{{ route('admin.settings', ['pane' => 'payments']) }}" class="sb-drop-sub {{ request()->query('pane') === 'payments' ? 'active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <line x1="2" y1="10" x2="22" y2="10"></line>
                            </svg>
                            Payments
                        </a>
                        <a href="{{ route('admin.settings', ['pane' => 'mail']) }}" class="sb-drop-sub {{ request()->query('pane') === 'mail' ? 'active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                            Mail
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main -->
        <div class="main" id="mainArea">
            <header class="topbar">
                <button class="tb-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" y1="7" x2="20" y2="7"></line>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <line x1="4" y1="17" x2="20" y2="17"></line>
                    </svg>
                </button>
                <div class="tb-search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" placeholder="Search tours, bookings, guests…">
                </div>
                <div class="tb-right">
                    <div class="tb-live"><span>Site live</span></div>
                    <a class="tb-iconbtn" href="{{ route('home') }}" target="_blank" rel="noopener" aria-label="View live site" title="View live site">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                            <path d="M15 3h6v6"></path>
                            <path d="M10 14 21 3"></path>
                        </svg>
                    </a>
                    <div class="tb-profile-wrap" id="tbProfileWrap">
                        <button type="button" class="tb-profile" id="tbProfileBtn" aria-haspopup="menu" aria-expanded="false" aria-label="Open profile menu">
                            <div class="tb-profile-avatar">{{ $currentAdminUser ? strtoupper(substr($currentAdminUser->name, 0, 2)) : 'AD' }}</div>
                            <div class="tb-profile-text">
                                <strong>{{ $currentAdminUser ? $currentAdminUser->name : 'Admin User' }}</strong>
                                <span>{{ $currentAdminUser ? ($currentAdminUser->roleLabel() ?? $currentAdminUser->email) : 'admin@example.com' }}</span>
                            </div>
                            <svg class="tb-profile-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </button>
                        <div class="tb-profile-menu" id="tbProfileMenu" role="menu">
                            <div class="tb-profile-menu-head">
                                <strong>{{ $currentAdminUser ? $currentAdminUser->name : 'Admin User' }}</strong>
                                <span>{{ $currentAdminUser ? $currentAdminUser->email : 'admin@example.com' }}</span>
                            </div>
                            <a href="{{ route('admin.profile') }}" class="tb-profile-item" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                <span>Profile</span>
                            </a>
                            <a href="{{ route('admin.settings') }}" class="tb-profile-item" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1.08-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                                <span>Settings</span>
                            </a>
                            <div class="tb-profile-divider"></div>
                            <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
                                @csrf
                                <button type="submit" class="tb-profile-item danger" role="menuitem">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <div class="view-wrap">
                <!-- Content -->
                @yield('content')
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    @stack('scripts')
    <script>
        // Auto-logout timer (5 minutes in milliseconds)
        const AUTO_LOGOUT_TIME = 5 * 60 * 1000;
        let autoLogoutTimer;

        // Reset the auto-logout timer on user activity
        function resetAutoLogoutTimer() {
            clearTimeout(autoLogoutTimer);
            autoLogoutTimer = setTimeout(() => {
                // Clear the session on the server side by redirecting to login
                window.location.href = "{{ route('admin.login') }}";
            }, AUTO_LOGOUT_TIME);
        }

        // Add event listeners for user activity
        ['click', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(event => {
            document.addEventListener(event, resetAutoLogoutTimer, true);
        });

        // Initialize the timer when the page loads
        resetAutoLogoutTimer();

        function toggleSidebar(){
            if(window.innerWidth <= 900){
                document.getElementById('sidebar').classList.toggle('mobile-open');
                document.getElementById('mobileOverlay').classList.toggle('show');
            } else {
                document.getElementById('sidebar').classList.toggle('collapsed');
            }
        }
        function closeMobileSidebar(){
            document.getElementById('sidebar').classList.remove('mobile-open');
            document.getElementById('mobileOverlay').classList.remove('show');
        }
        function toggleSbDrop(el){
            const drop = el.closest('.sb-drop');
            const wasOpen = drop.classList.contains('open');
            document.querySelectorAll('.sb-drop').forEach(d => d.classList.remove('open'));
            if(!wasOpen) drop.classList.add('open');
        }

        function openModal(id){ document.getElementById(id).classList.add('show'); }
        function closeModal(id){ document.getElementById(id).classList.remove('show'); }

        (function(){
            const btn = document.getElementById('tbProfileBtn');
            const menu = document.getElementById('tbProfileMenu');
            if (!btn || !menu) return;
            function closeProfileMenu(){ menu.classList.remove('show'); btn.setAttribute('aria-expanded','false'); }
            function toggleProfileMenu(){ const open = menu.classList.toggle('show'); btn.setAttribute('aria-expanded', open ? 'true' : 'false'); }
            btn.addEventListener('click', function(e){ e.stopPropagation(); toggleProfileMenu(); });
            document.addEventListener('click', function(e){ if (!menu.contains(e.target) && !btn.contains(e.target)) closeProfileMenu(); });
            document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeProfileMenu(); });
            menu.querySelectorAll('a,button').forEach(el => el.addEventListener('click', function(){ if (el.type !== 'submit') closeProfileMenu(); }));
        })();
    </script>
</body>
</html>
