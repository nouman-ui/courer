<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COURIER OS - Premium Dashboard Workspace</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg-main: #050714;
            --bg-sidebar: #090c24;
            --bg-card: rgba(13, 17, 45, 0.45);
            --bg-card-solid: #0d112d;
            --border-glow: rgba(99, 102, 241, 0.15);
            --border-subtle: rgba(255, 255, 255, 0.06);
            --purple-glow: #6366f1;
            --purple-gradient: linear-gradient(135deg, #3b82f6 0%, #7c3aed 100%);
            --sidebar-active-gradient: linear-gradient(90deg, #1d235a 0%, #0d112d 100%);
            --accent-gradient: linear-gradient(135deg, #2563eb 0%, #d946ef 100%);

            --cyan: #06b6d4;
            --green: #10b981;
            --orange: #f59e0b;
            --red: #ef4444;
            --magenta: #d946ef;

            --text-light: #ffffff;
            --text-normal: #94a3b8;
            --text-muted: #475569;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-light);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }


        .sidebar {
            width: 260px;
            background: var(--bg-sidebar);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 16px;
            border-right: 1px solid var(--border-subtle);
            position: fixed;
            height: 100vh;
            z-index: 10;
        }

        .brand-section {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            margin-bottom: 20px;
        }

        .brand-icon {
            width: 32px;
            height: 32px;
            background: var(--purple-gradient);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.4);
        }

        .brand-name {
            font-weight: 800;
            font-size: 18px;
            letter-spacing: 0.5px;
        }

        .brand-sub {
            font-size: 9px;
            color: var(--text-normal);
            letter-spacing: 0.5px;
            font-weight: 600;
            display: block;
        }

        .navigation-menu {
            display: flex;
            flex-direction: column;
            gap: 2px;
            overflow-y: auto;
            max-height: calc(100vh - 340px);
            padding-right: 2px;
        }

        .navigation-menu::-webkit-scrollbar {
            width: 4px;
        }

        .navigation-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .nav-link-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            color: var(--text-normal);
            text-decoration: none;
            font-weight: 500;
            font-size: 13px;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .nav-link-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-link-item svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .nav-link-item:hover {
            color: var(--text-light);
            background: rgba(255, 255, 255, 0.03);
        }

        .nav-link-item.active {
            color: var(--text-light);
            background: var(--sidebar-active-gradient);
            font-weight: 600;
            border-left: 3px solid var(--purple-glow);
            border-radius: 0 10px 10px 0;
        }

        .nav-badge {
            background: #3b82f6;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 8px;
            font-weight: 700;
        }

        .nav-badge.magenta {
            background: var(--magenta);
        }


        .sidebar-banner-card {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.08) 0%, rgba(124, 58, 237, 0.08) 100%);
            border: 1px solid rgba(99, 102, 241, 0.15);
            border-radius: 16px;
            padding: 16px;
            margin: 12px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .banner-art-container {
            width: 100%;
            height: 75px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 8px;
        }

        .banner-art-container img {
            max-height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 10px 15px rgba(0, 0, 0, 0.5));
        }

        .banner-heading {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-light);
            margin-bottom: 2px;
        }

        .banner-subtext {
            font-size: 10px;
            color: var(--text-normal);
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .btn-banner-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            background: var(--purple-gradient);
            padding: 8px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            color: white;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .btn-banner-action:hover {
            opacity: 0.9;
        }


        .profile-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px;
            background: rgba(13, 17, 45, 0.8);
            border-radius: 12px;
            border: 1px solid var(--border-subtle);
        }

        .profile-left-meta {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-avatar-frame {
            position: relative;
            width: 34px;
            height: 34px;
        }

        .profile-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-online-dot {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 9px;
            height: 9px;
            background: var(--green);
            border-radius: 50%;
            border: 1.5px solid var(--bg-sidebar);
        }

        .profile-title-name {
            font-size: 12.5px;
            font-weight: 600;
            display: block;
            color: var(--text-light);
        }

        .profile-role-sub {
            font-size: 11px;
            color: var(--text-normal);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .btn-logout-trigger {
            background: none;
            border: none;
            color: var(--text-normal);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .btn-logout-trigger:hover {
            color: var(--red);
            background: rgba(239, 68, 68, 0.1);
        }

        .btn-logout-trigger svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
        }


        .workspace-wrapper {
            flex-grow: 1;
            margin-left: 260px;
            padding: 32px;
            width: calc(100% - 260px);
        }

        .workspace-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .header-greeting h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .header-greeting p {
            font-size: 13px;
            color: var(--text-normal);
        }

        .header-controls {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .search-input-box {
            position: relative;
            width: 280px;
        }

        .search-field {
            width: 100%;
            background: #0b0e29;
            border: 1px solid var(--border-subtle);
            padding: 9px 16px 9px 36px;
            border-radius: 10px;
            color: var(--text-light);
            font-size: 13px;
            outline: none;
        }

        .search-box-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            stroke: var(--text-normal);
        }

        .icon-action-btn {
            background: #0b0e29;
            border: 1px solid var(--border-subtle);
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-normal);
            position: relative;
        }

        .btn-badge-dot {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 14px;
            height: 14px;
            background: #3b82f6;
            border-radius: 50%;
            font-size: 9px;
            font-weight: 700;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }


        .metrics-card-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        @media (min-width: 1400px) {
            .metrics-card-row {
                grid-template-columns: repeat(6, 1fr);
            }
        }

        .stat-glow-card {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .stat-icon-frame {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-ellipsis {
            color: var(--text-muted);
            font-weight: 700;
            font-size: 12px;
        }

        .stat-label {
            font-size: 11.5px;
            color: var(--text-normal);
            font-weight: 500;
            margin-bottom: 4px;
        }

        .stat-numeric-value {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .stat-percentage-trend {
            font-size: 10.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .sc-total {
            border-top: 2px solid var(--purple-glow);
        }

        .sc-total .stat-icon-frame {
            background: rgba(99, 102, 241, 0.1);
            color: var(--purple-glow);
        }

        .sc-transit .stat-icon-frame {
            background: rgba(6, 182, 212, 0.1);
            color: var(--cyan);
        }

        .sc-delivered .stat-icon-frame {
            background: rgba(16, 185, 129, 0.1);
            color: var(--green);
        }

        .sc-pending .stat-icon-frame {
            background: rgba(245, 158, 11, 0.1);
            color: var(--orange);
        }

        .sc-cancelled .stat-icon-frame {
            background: rgba(239, 68, 68, 0.1);
            color: var(--red);
        }

        .sc-revenue .stat-icon-frame {
            background: rgba(217, 70, 239, 0.1);
            color: var(--magenta);
        }


        .grid-visual-section {
            display: grid;
            grid-template-columns: 2fr 1.1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .map-card-wrapper {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .map-header-sub {
            font-size: 12px;
            color: var(--text-normal);
            margin-top: 2px;
        }

        .map-image-viewport {
            width: 100%;
            height: 350px;
            border-radius: 14px;
            margin-top: 16px;
            background: #030512;
            border: 1px solid rgba(255, 255, 255, 0.03);
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .map-svg-bg {
            width: 95%;
            height: 95%;
            opacity: 0.12;
            stroke: #3b82f6;
            stroke-width: 1.2;
            fill: none;
        }

        .live-map-marker {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .marker-pulse-ring {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            position: relative;
        }

        .marker-pulse-ring::after {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 2px solid currentColor;
            animation: coreRingPulse 2s infinite cubic-bezier(0.25, 0, 0, 1);
        }

        @keyframes coreRingPulse {
            0% {
                transform: scale(0.6);
                opacity: 1;
            }

            100% {
                transform: scale(2);
                opacity: 0;
            }
        }

        .marker-tooltip-box {
            position: absolute;
            bottom: 16px;
            background: #090c24;
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--text-light);
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.6);
            display: flex;
            flex-direction: column;
        }

        .marker-tooltip-box span {
            font-size: 9.5px;
            color: var(--text-normal);
            font-weight: 500;
        }

        .map-floating-overlay {
            position: absolute;
            left: 16px;
            top: 16px;
            background: rgba(9, 12, 36, 0.9);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .overlay-stat-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 600;
        }

        .overlay-bullet-node {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }


        .activity-panel-wrapper {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 22px;
            display: flex;
            flex-direction: column;
        }

        .panel-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .panel-header-row h4 {
            font-size: 15px;
            font-weight: 700;
        }

        .select-filter-dropdown {
            background: #0b0e29;
            color: var(--text-normal);
            border: 1px solid var(--border-subtle);
            font-size: 11.5px;
            padding: 5px 10px;
            border-radius: 8px;
            outline: none;
        }

        .activity-logs-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
            overflow-y: auto;
            max-height: 300px;
            padding-right: 4px;
        }

        .activity-row-item {
            display: flex;
            gap: 12px;
            position: relative;
        }

        .activity-row-item::before {
            content: '';
            position: absolute;
            left: 4px;
            top: 14px;
            bottom: -20px;
            width: 1.5px;
            background: rgba(255, 255, 255, 0.04);
        }

        .activity-row-item:last-child::before {
            display: none;
        }

        .activity-indicator-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-top: 4px;
            z-index: 2;
            border: 2px solid var(--bg-main);
        }

        .activity-body-data {
            flex-grow: 1;
        }

        .activity-header-meta {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .activity-time-stamp {
            font-size: 10.5px;
            color: var(--text-normal);
            font-weight: 400;
        }

        .activity-sub-location {
            font-size: 11.5px;
            color: var(--text-normal);
        }


        .bottom-charts-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .chart-box-panel {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            min-height: 220px;
        }

        .bar-chart-container {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-grow: 1;
            margin-top: 12px;
            height: 90px;
        }

        .bar-chart-node {
            flex-grow: 1;
            background: rgba(255, 255, 255, 0.01);
            border-radius: 4px;
            position: relative;
            height: 100%;
        }

        .bar-chart-fill {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: var(--purple-gradient);
            border-radius: 4px;
            transition: height 0.4s;
        }

        .bar-chart-labels {
            display: flex;
            justify-content: space-between;
            font-size: 9.5px;
            color: var(--text-normal);
            margin-top: 8px;
        }

        .donut-chart-simulation-wrapper {
            position: relative;
            width: 110px;
            height: 110px;
            margin: auto;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: conic-gradient(var(--cyan) 0% 35%, var(--green) 35% 80%, var(--orange) 80% 95%, var(--red) 95% 100%);
        }

        .donut-center-hole {
            width: 84px;
            height: 84px;
            background: var(--bg-main);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .donut-center-value {
            font-size: 18px;
            font-weight: 700;
        }

        .donut-center-label {
            font-size: 9px;
            color: var(--text-normal);
            text-transform: uppercase;
        }

        .financial-amount {
            font-size: 22px;
            font-weight: 800;
            color: #ffffff;
            margin: 6px 0 16px;
        }

        .financial-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: auto;
            font-size: 12px;
        }

        .financial-item {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.04);
            padding-bottom: 4px;
        }

        .branch-ranking-stack {
            display: flex;
            flex-direction: column;
            gap: 12px;
            flex-grow: 1;
            justify-content: center;
        }

        .branch-rank-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rank-index-badge {
            width: 22px;
            height: 22px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-subtle);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10.5px;
            font-weight: 700;
            color: var(--text-normal);
        }

        .branch-meta-metrics {
            flex-grow: 1;
        }

        .branch-title-metrics-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .progress-track-bg {
            height: 5px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 6px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            border-radius: 6px;
            background: var(--purple-gradient);
        }


        .micro-metrics-horizon-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr 1.6fr 1.3fr 1.1fr;
            gap: 14px;
            align-items: stretch;
        }

        .micro-card-panel {
            background: rgba(13, 17, 45, 0.35);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .micro-icon-container {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.03);
            color: var(--text-light);
        }

        .micro-card-panel.success-bg .micro-icon-container {
            background: rgba(16, 185, 129, 0.1);
            color: var(--green);
        }

        .micro-card-panel.primary-bg .micro-icon-container {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        .micro-meta-label {
            font-size: 11px;
            color: var(--text-normal);
            font-weight: 500;
            display: block;
            margin-bottom: 2px;
        }

        .micro-meta-value {
            font-size: 14.5px;
            font-weight: 700;
            color: white;
        }

        .micro-sub-growth {
            font-size: 9.5px;
            font-weight: 600;
            margin-left: 4px;
        }


        .map-image-viewport {
            width: 100%;
            height: 450px;
            border-radius: 14px;
            margin-top: 16px;
            background: #040613;
            border: 1px solid rgba(255, 255, 255, 0.04);
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .map-image-viewport img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            opacity: 0.85;
            filter: brightness(0.8) contrast(1.1);
        }

        .premium-promo-card {
            background: linear-gradient(135deg, #1d1b4e 0%, #0b0e29 100%);
            border: 1px solid rgba(139, 92, 246, 0.25);
            position: relative;
            overflow: hidden;
        }

        .premium-promo-card::after {
            content: '👑';
            position: absolute;
            right: -8px;
            bottom: -8px;
            font-size: 48px;
            opacity: 0.15;
            transform: rotate(-15deg);
        }

        .premium-promo-title {
            font-size: 12px;
            font-weight: 700;
            color: white;
            margin-bottom: 2px;
        }

        .premium-promo-sub {
            font-size: 10px;
            color: var(--text-normal);
            margin-bottom: 8px;
        }

        .premium-promo-btn {
            display: inline-flex;
            align-items: center;
            background: var(--purple-gradient);
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            color: white;
            text-decoration: none;

        }


html,
body{
    width:100%;
    overflow-x:hidden;
}


img{
    max-width:100%;
    height:auto;
}


.dashboard-container{
    width:100%;
    min-height:100vh;
}


@media screen and (min-width:1800px){

    .workspace-wrapper{
        padding:50px;
    }

    .metrics-card-row{
        grid-template-columns:repeat(6,1fr);
    }

    .bottom-charts-row{
        grid-template-columns:repeat(4,1fr);
    }

    .micro-metrics-horizon-grid{
        grid-template-columns:repeat(5,1fr);
    }

    .map-image-viewport{
        height:600px;
    }

}


@media screen and (max-width:1400px){

    .metrics-card-row{
        grid-template-columns:repeat(3,1fr);
    }

    .bottom-charts-row{
        grid-template-columns:repeat(2,1fr);
    }

    .micro-metrics-horizon-grid{
        grid-template-columns:repeat(3,1fr);
    }

}

@media screen and (max-width:1200px){

    .workspace-wrapper{
        padding:20px;
    }

    .search-input-box{
        width:220px;
    }

    .workspace-header{
        flex-wrap:wrap;
        gap:15px;
    }

    .grid-visual-section{
        grid-template-columns:1fr;
    }

}


@media screen and (max-width:992px){

    .dashboard-container{
        flex-direction:column;
    }

    .sidebar{
        width:100%;
        position:relative;
        height:auto;
        border-right:none;
        border-bottom:1px solid rgba(255,255,255,0.08);
    }

    .workspace-wrapper{
        width:100%;
        margin-left:0;
        padding:18px;
    }

    .workspace-header{
        flex-direction:column;
        align-items:flex-start;
    }

    .header-controls{
        width:100%;
        flex-wrap:wrap;
    }

    .search-input-box{
        width:100%;
    }

    .metrics-card-row{
        grid-template-columns:repeat(2,1fr);
    }

    .bottom-charts-row{
        grid-template-columns:repeat(2,1fr);
    }

    .micro-metrics-horizon-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .map-image-viewport{
        height:320px;
    }

}


@media screen and (max-width:768px){

    .workspace-wrapper{
        padding:15px;
    }

    .metrics-card-row,
    .bottom-charts-row,
    .micro-metrics-horizon-grid{
        grid-template-columns:1fr;
    }

    .workspace-header h2{
        font-size:22px;
    }

    .header-greeting p{
        font-size:12px;
    }

    .chart-box-panel,
    .map-card-wrapper,
    .activity-panel-wrapper{
        padding:15px;
    }

    .navigation-menu{
        max-height:none;
    }

    .map-image-viewport{
        height:250px;
    }

    .profile-container{
        flex-direction:column;
        gap:10px;
    }

    .header-controls{
        flex-direction:column;
        width:100%;
    }

    .search-input-box{
        width:100%;
    }

    .icon-action-btn{
        width:100%;
    }

    .financial-amount{
        font-size:20px;
    }

}


@media screen and (max-width:480px){

    .workspace-wrapper{
        padding:10px;
    }

    .brand-section{
        justify-content:center;
        text-align:center;
    }

    .brand-name{
        font-size:16px;
    }

    .brand-sub{
        font-size:8px;
    }

    .stat-numeric-value{
        font-size:18px;
    }

    .map-image-viewport{
        height:200px;
    }

    .marker-tooltip-box{
        font-size:8px;
        padding:4px 6px;
    }

    .activity-header-meta{
        flex-direction:column;
        gap:4px;
    }

    .bar-chart-labels{
        font-size:8px;
    }

}


@media screen and (max-width:280px){

    body{
        font-size:10px;
    }

    .sidebar{
        padding:8px;
    }

    .workspace-wrapper{
        padding:5px;
    }

    .metrics-card-row,
    .bottom-charts-row,
    .micro-metrics-horizon-grid{
        grid-template-columns:1fr;
        gap:8px;
    }

    .stat-glow-card,
    .chart-box-panel,
    .micro-card-panel{
        padding:10px;
        border-radius:10px;
    }

    .workspace-header h2{
        font-size:14px;
    }

    .map-image-viewport{
        height:120px;
    }

    .navigation-menu{
        gap:5px;
    }

    .nav-link-item{
        font-size:10px;
        padding:8px;
    }

    .profile-container{
        padding:8px;
    }

}


table{
    width:100%;
    overflow-x:auto;
    display:block;
}


svg{
    max-width:100%;
}


.stat-glow-card,
.chart-box-panel,
.micro-card-panel,
.activity-panel-wrapper,
.map-card-wrapper{
    width:100%;
    overflow:hidden;
}


button,
a{
    touch-action:manipulation;
}
    </style>
</head>

<body>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div>
                <div class="brand-section">
                    <div class="brand-icon">
                        <img src="{{ asset('asset/images/Logo1-removebg-preview.png') }}" alt="Logo"
                            style="width: 40px; height: 40px; object-fit: contain;">
                    </div>
                    <div>
                        <span class="brand-name">COURIER</span>
                        <span class="brand-sub">MANAGEMENT SYSTEM</span>
                    </div>
                </div>

                <nav class="navigation-menu">
                    <a href="{{ route('dashboard') }}" class="nav-link-item active ">
                        <span class="nav-link-left">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="9" rx="1" />
                                <rect x="14" y="3" width="7" height="5" rx="1" />
                                <rect x="14" y="12" width="7" height="9" rx="1" />
                                <rect x="3" y="16" width="7" height="5" rx="1" />
                            </svg>
                            Dashboard
                        </span>
                    </a>

                    <a href="{{ route('shipments.create') }}" class="nav-link-item ">
                        <span class="nav-link-left">
                            <svg viewBox="0 0 24 24">
                                <path
                                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                            </svg>
                            Shipments
                        </span>
                        <span class="nav-badge">{{ $shipments->count() }}</span>
                    </a>

                    <a href="{{ route('agents.index') }}" class="nav-link-item ">
                        <span class="nav-link-left">
                            <svg viewBox="0 0 24 24">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            Agents
                        </span>
                    </a>
                    <a href="{{ route('branches.index') }}" class="nav-link-item ">
                        <span class="nav-link-left">
                            <svg viewBox="0 0 24 24">
                                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                            </svg>
                            Branches
                        </span>
                        <span class="nav-badge">{{ $branches->count() }}</span>
                    </a>

                    <a href="{{ route('shipments.track_form') }}" class="nav-link-item ">
                        <span class="nav-link-left">
                            <svg viewBox="0 0 24 24">
                                <path
                                    d="M12 2a10 10 0 0 0-10 10c0 5.523 4.477 10 10 10s10-4.477 10-10A10 10 0 0 0 12 2zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z" />
                            </svg>
                            Tracking
                        </span>
                    </a>


                    <a href="{{ route('profile.update') }}" class="nav-link-item">
                        <span class="nav-link-left">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                            </svg>
                            Settings
                        </span>
                    </a>
                </nav>
            </div>

            <div>
                <div class="sidebar-banner-card">
                    <div class="banner-art-container">
                        <img src="{{ asset('asset/images/truck12.png') }}" alt="Delivery Truck"
                            style="max-width: 100%; height: auto;">
                    </div>
                    <div class="banner-heading">Delivering Trust</div>
                    <div class="banner-subtext">Beyond Boundaries Fast. Secure. Reliable.</div>
                    <a href="#" class="btn-banner-action">View Details →</a>
                </div>

                <div class="profile-container">
                    <div class="profile-left-meta">
                        <div class="profile-avatar-frame">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=100&q=80"
                                alt="Admin avatar" class="profile-img">
                            <span class="profile-online-dot"></span>
                        </div>
                        <div>
                            <span class="profile-title-name">Admin User</span>
                            <span class="profile-role-sub"><span
                                    style="width:5px; height:5px; border-radius:50%; background:var(--green)"></span>Super
                                Admin</span>
                        </div>
                    </div>

                    <button class="btn-logout-trigger"
                        onclick="event.preventDefault(); document.getElementById('logout-core-form').submit();"
                        title="Sign Out Securely">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                    </button>

                    <form id="logout-core-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </aside>

        <main class="workspace-wrapper">
            <header class="workspace-header">
                <div class="header-greeting">
                    <h2>Dashboard</h2>
                    <p>Welcome back, Admin! </p>
                </div>

            </header>

            <section class="metrics-card-row">
                <div class="stat-glow-card sc-total">
                    <div class="stat-card-header">
                        <div class="stat-icon-frame"><svg width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path
                                    d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                            </svg></div>
                        <span class="stat-ellipsis">•••</span>
                    </div>
                    <span class="stat-label">Total Shipments</span>
                    <span class="stat-numeric-value">{{ $shipments->count() }}</span>
                    <span class="stat-percentage-trend" style="color: var(--green);">↗ 24.5% <span
                            style="color:var(--text-muted); font-weight:400">vs last month</span></span>
                </div>

                <div class="stat-glow-card sc-transit">
                    <div class="stat-card-header">
                        <div class="stat-icon-frame"><svg width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="1" y="3" width="15" height="13" />
                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                            </svg></div>
                        <span class="stat-ellipsis">•••</span>
                    </div>
                    <span class="stat-label">In Transit</span>
                    <span class="stat-numeric-value">{{ $shipments->where('status', 'In Transit')->count() }}</span>
                    <span class="stat-percentage-trend" style="color: var(--cyan);">↗ 12.3% <span
                            style="color:var(--text-muted); font-weight:400">vs last month</span></span>
                </div>

                <div class="stat-glow-card sc-delivered">
                    <div class="stat-card-header">
                        <div class="stat-icon-frame"><svg width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="9 11 12 14 22 4" />
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                            </svg></div>
                        <span class="stat-ellipsis">•••</span>
                    </div>
                    <span class="stat-label">Delivered</span>
                    <span class="stat-numeric-value">{{ $shipments->where('status', 'Delivered')->count() }}</span>
                    <span class="stat-percentage-trend" style="color: var(--green);">↗ 28.7% <span
                            style="color:var(--text-muted); font-weight:400">vs last month</span></span>
                </div>

                <div class="stat-glow-card sc-pending">
                    <div class="stat-card-header">
                        <div class="stat-icon-frame"><svg width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg></div>
                        <span class="stat-ellipsis">•••</span>
                    </div>
                    <span class="stat-label">Pending</span>
                    <span
                        class="stat-numeric-value">{{ $shipments->whereIn('status', ['Picked Up', 'Pending'])->count() }}</span>
                    <span class="stat-percentage-trend" style="color: var(--orange);">↘ 4.5% <span
                            style="color:var(--text-muted); font-weight:400">vs last month</span></span>
                </div>

                <div class="stat-glow-card sc-cancelled">
                    <div class="stat-card-header">
                        <div class="stat-icon-frame"><svg width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="15" y1="9" x2="9" y2="15" />
                            </svg></div>
                        <span class="stat-ellipsis">•••</span>
                    </div>
                    <span class="stat-label">Cancelled</span>
                    <span class="stat-numeric-value">{{ $shipments->where('status', 'Cancelled')->count() }}</span>
                    <span class="stat-percentage-trend" style="color: var(--red);">↘ 8.6% <span
                            style="color:var(--text-muted); font-weight:400">vs last month</span></span>
                </div>

                <div class="stat-glow-card sc-revenue">
                    <div class="stat-card-header">
                        <div class="stat-icon-frame"><span style="font-weight:800; font-size:14px;">$</span></div>
                        <span class="stat-ellipsis">•••</span>
                    </div>
                    <span class="stat-label">Revenue</span>
                    <span class="stat-numeric-value">${{ number_format($shipments->sum('billing_amount'), 0) }}</span>
                    <span class="stat-percentage-trend" style="color: var(--green);">↗ 18.6% <span
                            style="color:var(--text-muted); font-weight:400">vs last month</span></span>
                </div>
            </section>

            <section class="grid-visual-section">
                <div class="map-card-wrapper">
                    <div>
                        <h4>Live Shipment Tracking</h4>
                        <p class="map-header-sub">Real-time overview of all shipments active inside system network</p>
                    </div>

                    <div class="map-image-viewport">
                        <img src="{{ asset('asset/images/map12.png') }}" alt="Operational Core Network Blueprint">

                        <svg class="map-svg-bg" viewBox="0 0 100 100">
                            <path d="M 20,75 Q 35,45 55,40" />
                            <path d="M 55,40 Q 65,30 85,25" />
                            <path d="M 20,75 Q 50,60 85,25" />
                        </svg>

                        @foreach ($branches as $branch)
                            @php
                                $top = '50%';
                                $left = '50%';
                                $color = 'var(--purple-glow)';
                                if (str_contains(strtolower($branch->name), 'saddar')) {
                                    $top = '75%';
                                    $left = '22%';
                                    $color = 'var(--magenta)';
                                } elseif (str_contains(strtolower($branch->name), 'gulshan')) {
                                    $top = '40%';
                                    $left = '55%';
                                    $color = 'var(--cyan)';
                                } elseif (str_contains(strtolower($branch->name), 'core')) {
                                    $top = '25%';
                                    $left = '82%';
                                    $color = 'var(--green)';
                                }
                            @endphp
                            <div class="live-map-marker"
                                style="top: {{ $top }}; left: {{ $left }};">
                                <div class="marker-pulse-ring"
                                    style="color: {{ $color }}; background-color: {{ $color }};"></div>
                                <div class="marker-tooltip-box">
                                    {{ ucfirst($branch->name) }}
                                    <span>{{ $shipments->where('branch_id', $branch->id)->count() }} Shipments</span>
                                </div>
                            </div>
                        @endforeach

                        <div class="map-floating-overlay">
                            <div class="overlay-stat-row"><span class="overlay-bullet-node"
                                    style="background: var(--magenta);"></span><span>Saddar Core</span></div>
                            <div class="overlay-stat-row"><span class="overlay-bullet-node"
                                    style="background: var(--cyan);"></span><span>Gulshan Hub</span></div>
                            <div class="overlay-stat-row"><span class="overlay-bullet-node"
                                    style="background: var(--green);"></span><span>Lahore Node</span></div>
                        </div>
                    </div>
                </div>

                <div class="activity-panel-wrapper">
                    <div class="panel-header-row">
                        <h4>Recent Activity</h4>
                        <select class="select-filter-dropdown">
                            <option>All Activity</option>
                        </select>
                    </div>

                    <div class="activity-logs-stack">
                        @foreach ($shipments->sortByDesc('created_at') as $shipment)
                            @php
                                $dotColor = 'var(--orange)';
                                if ($shipment->status == 'In Transit') {
                                    $dotColor = 'var(--cyan)';
                                }
                                if ($shipment->status == 'Delivered') {
                                    $dotColor = 'var(--green)';
                                }
                                if ($shipment->status == 'Cancelled') {
                                    $dotColor = 'var(--red)';
                                }
                            @endphp
                            <div class="activity-row-item">
                                <div class="activity-indicator-dot"
                                    style="background: {{ $dotColor }}; box-shadow: 0 0 8px {{ $dotColor }};">
                                </div>
                                <div class="activity-body-data">
                                    <div class="activity-header-meta">
                                        <span>{{ $shipment->tracking_number }} <span
                                                style="color: {{ $dotColor }}; font-size:11px; margin-left:4px;">{{ $shipment->status }}</span></span>
                                        <span
                                            class="activity-time-stamp">{{ \Carbon\Carbon::parse($shipment->created_at)->diffForHumans() }}</span>
                                    </div>
                                    <div class="activity-sub-location">
                                        {{ $shipment->sender_name }} ➔ {{ $shipment->receiver_name }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="bottom-charts-row">
                <div class="chart-box-panel">
                    <div class="panel-header-row">
                        <h4>Monthly Shipments</h4>
                    </div>
                    <div class="bar-chart-container">
                        @foreach ($branches as $branch)
                            @php
                                $count = $shipments->where('branch_id', $branch->id)->count();
                                $height = $shipments->count() > 0 ? ($count / $shipments->count()) * 100 : 10;
                            @endphp
                            <div class="bar-chart-node">
                                <div class="bar-chart-fill" style="height: {{ max($height, 25) }}%;"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="bar-chart-labels">
                        @foreach ($branches as $branch)
                            <span>{{ ucfirst($branch->name) }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="chart-box-panel">
                    <div class="panel-header-row">
                        <h4>Shipment Status</h4>
                    </div>
                    <div class="donut-chart-simulation-wrapper">
                        <div class="donut-center-hole">
                            <span class="donut-center-value">{{ $shipments->count() }}</span>
                            <span class="donut-center-label">Total</span>
                        </div>
                    </div>
                </div>

                <div class="chart-box-panel">
                    <div class="panel-header-row">
                        <h4>Revenue Overview</h4>
                    </div>
                    <div class="financial-amount">${{ number_format($shipments->sum('billing_amount'), 0) }}</div>
                    <div class="financial-list">
                        <div class="financial-item"><span>Standard
                                Logistics</span><span>${{ number_format($shipments->where('courier_type', 'Standard')->sum('billing_amount'), 0) }}</span>
                        </div>
                        <div class="financial-item"><span>Express Premium</span><span
                                style="color:var(--magenta)">${{ number_format($shipments->where('courier_type', 'Express')->sum('billing_amount'), 0) }}</span>
                        </div>
                    </div>
                </div>

                <div class="chart-box-panel">
                    <div class="panel-header-row">
                        <h4>Top Performing Branches</h4>
                    </div>
                    <div class="branch-ranking-stack">
                        @foreach ($branches as $index => $branch)
                            @php
                                $branchCount = $shipments->where('branch_id', $branch->id)->count();
                                $percentage =
                                    $shipments->count() > 0 ? round(($branchCount / $shipments->count()) * 100) : 0;
                            @endphp
                            <div class="branch-rank-row">
                                <div class="rank-index-badge">{{ $index + 1 }}</div>
                                <div class="branch-meta-metrics">
                                    <div class="branch-title-metrics-row"><span>{{ ucfirst($branch->name) }}
                                            Branch</span><span>{{ number_format($branchCount) }}</span></div>
                                    <div class="progress-track-bg">
                                        <div class="progress-bar-fill" style="width: {{ $percentage }}%;"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="micro-metrics-horizon-grid">
                <div class="micro-card-panel">
                    <div class="micro-icon-container">⏱️</div>
                    <div>
                        <span class="micro-meta-label">Average Delivery Time</span>
                        <div class="micro-meta-value">2.4 Days <span class="micro-sub-growth"
                                style="color:var(--green)">↓ 0.6</span></div>
                    </div>
                </div>

                <div class="micro-card-panel success-bg">
                    <div class="micro-icon-container">🛡️</div>
                    <div>
                        <span class="micro-meta-label">Delivery Success Rate</span>
                        <div class="micro-meta-value">98.2% <span class="micro-sub-growth"
                                style="color:var(--green)">↑ 1.2%</span></div>
                    </div>
                </div>

                <div class="micro-card-panel premium-promo-card">
                    <div class="premium-promo-title">Go Premium</div>
                    <div class="premium-promo-sub">Unlock advanced map nodes.</div>
                    <a href="#" class="premium-promo-btn">Upgrade Now →</a>
                </div>

                <div class="micro-card-panel primary-bg">
                    <div class="micro-icon-container">👤</div>
                    <div>
                        <span class="micro-meta-label">Total Customers</span>
                        <div class="micro-meta-value">8,450 <span class="micro-sub-growth"
                                style="color:var(--green)">↑ 12.7%</span></div>
                    </div>
                </div>

                <div class="micro-card-panel primary-bg">
                    <div class="micro-icon-container">💼</div>
                    <div>
                        <span class="micro-meta-label">Total Agents</span>
                        <div class="micro-meta-value">320 <span class="micro-sub-growth" style="color:var(--green)">↑
                                8.4%</span></div>
                    </div>
                </div>
            </section>
        </main>
    </div>

</body>

</html>
