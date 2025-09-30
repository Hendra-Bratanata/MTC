<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MTC Modern Card Collection - Advanced UI Components</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #ec4899;
            --accent: #06b6d4;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1f2937;
            --light: #f3f4f6;
            --glass: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f23;
            color: #ffffff;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(99, 102, 241, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(236, 72, 153, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(6, 182, 212, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 90% 90%, rgba(16, 185, 129, 0.3) 0%, transparent 50%),
                linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
            z-index: -2;
        }

        .grid-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: -1;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        /* Header Styles */
        .main-header {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--glass-border);
            position: relative;
            overflow: hidden;
        }

        .main-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(99, 102, 241, 0.1), transparent, rgba(236, 72, 153, 0.1), transparent);
            animation: rotate 30s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .main-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 4rem;
            font-weight: 900;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent), var(--success));
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 8s ease infinite;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .main-header p {
            font-size: 1.2rem;
            font-weight: 300;
            opacity: 0.8;
            position: relative;
            z-index: 1;
        }

        /* Navigation Tabs */
        .nav-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            padding: 2rem;
            flex-wrap: wrap;
        }

        .nav-tab {
            padding: 0.75rem 1.5rem;
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .nav-tab::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .nav-tab:hover::before {
            left: 100%;
        }

        .nav-tab:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
        }

        .nav-tab.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-color: transparent;
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }

        /* Card Container */
        .cards-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        /* Base Card Styles */
        .modern-card {
            background: rgba(30, 30, 46, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .modern-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent), var(--success));
            background-size: 300% 100%;
            animation: gradientMove 3s ease infinite;
        }

        @keyframes gradientMove {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .modern-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(99, 102, 241, 0.4);
        }

        /* Basic Matrix Card */
        .matrix-card {
            font-family: 'JetBrains Mono', monospace;
        }

        .matrix-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .matrix-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary);
        }

        .matrix-status {
            padding: 0.25rem 0.75rem;
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid var(--success);
            border-radius: 20px;
            font-size: 0.8rem;
            color: var(--success);
        }

        .matrix-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .matrix-item {
            padding: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .matrix-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 0.5rem;
        }

        .matrix-value {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--accent);
        }

        /* Icon Card */
        .icon-card {
            text-align: center;
        }

        .icon-container {
            width: 120px;
            height: 120px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            animation: iconPulse 2s ease-in-out infinite;
        }

        @keyframes iconPulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.7); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(99, 102, 241, 0); }
        }

        .icon-container i {
            font-size: 3rem;
            color: white;
        }

        .icon-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .icon-description {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
        }

        /* Progress Card */
        .progress-card h3 {
            margin-bottom: 2rem;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .progress-item {
            margin-bottom: 2rem;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .progress-label {
            font-weight: 500;
            color: rgba(255, 255, 255, 0.9);
        }

        .progress-value {
            font-weight: 600;
            color: var(--primary);
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 10px;
            transition: width 1s ease;
            position: relative;
            overflow: hidden;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* Stats Card */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-box {
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .stat-box:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-2px);
        }

        .stat-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: white;
        }

        .stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Chart Card */
        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 1rem;
        }

        /* Profile Card */
        .profile-card {
            text-align: center;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid var(--primary);
            position: relative;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-name {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .profile-role {
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 1.5rem;
        }

        .profile-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .profile-stat {
            text-align: center;
        }

        .profile-stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
        }

        .profile-stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Feature Card */
        .feature-list {
            list-style: none;
        }

        .feature-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature-item:last-child {
            border-bottom: none;
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            background: rgba(99, 102, 241, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            color: var(--primary);
        }

        .feature-text {
            flex: 1;
        }

        .feature-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .feature-description {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Activity Card */
        .activity-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-time {
            min-width: 80px;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.5);
            margin-right: 1rem;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .activity-description {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Pricing Card */
        .pricing-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .pricing-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .pricing-price {
            font-size: 3rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .pricing-period {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .pricing-features {
            list-style: none;
            margin: 2rem 0;
        }

        .pricing-feature {
            display: flex;
            align-items: center;
            padding: 0.75rem 0;
            color: rgba(255, 255, 255, 0.8);
        }

        .pricing-feature i {
            color: var(--success);
            margin-right: 0.75rem;
        }

        .pricing-button {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .pricing-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }

        /* Alert Card */
        .alert-card {
            border-left: 4px solid var(--warning);
        }

        .alert-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .alert-icon {
            font-size: 1.5rem;
            color: var(--warning);
            margin-right: 1rem;
        }

        .alert-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .alert-message {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .alert-actions {
            display: flex;
            gap: 1rem;
        }

        .alert-button {
            flex: 1;
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .alert-button.primary {
            background: var(--primary);
            color: white;
        }

        .alert-button.secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Timeline Card */
        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, var(--primary), var(--secondary), var(--accent));
        }

        .timeline-item {
            position: relative;
            padding-bottom: 2rem;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -2.5rem;
            top: 0.5rem;
            width: 12px;
            height: 12px;
            background: var(--primary);
            border-radius: 50%;
            border: 2px solid #0f0f23;
        }

        .timeline-content {
            background: rgba(255, 255, 255, 0.05);
            padding: 1rem;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .timeline-date {
            font-size: 0.8rem;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .timeline-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .timeline-description {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Team Card */
        .team-members {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .team-member {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            padding: 0.75rem;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .team-member-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            margin-right: 0.5rem;
        }

        .team-member-name {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .team-member-role {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Weather Card */
        .weather-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .weather-location {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .weather-date {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .weather-main {
            text-align: center;
            margin-bottom: 2rem;
        }

        .weather-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .weather-temp {
            font-size: 3rem;
            font-weight: 300;
            margin-bottom: 0.5rem;
        }

        .weather-description {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            text-transform: capitalize;
        }

        .weather-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        .weather-detail {
            text-align: center;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .weather-detail-icon {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--accent);
        }

        .weather-detail-value {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .weather-detail-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Music Card */
        .music-player {
            text-align: center;
        }

        .music-album {
            width: 200px;
            height: 200px;
            margin: 0 auto 2rem;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            animation: albumRotate 20s linear infinite;
        }

        @keyframes albumRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .music-album img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .music-info {
            margin-bottom: 2rem;
        }

        .music-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .music-artist {
            color: var(--primary);
            font-weight: 500;
        }

        .music-controls {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .music-control {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .music-control:hover {
            background: var(--primary);
            transform: scale(1.1);
        }

        .music-control.play {
            width: 60px;
            height: 60px;
            background: var(--primary);
        }

        .music-progress {
            margin-bottom: 1rem;
        }

        .music-progress-bar {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            overflow: hidden;
        }

        .music-progress-fill {
            height: 100%;
            width: 35%;
            background: var(--primary);
            border-radius: 3px;
        }

        .music-time {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-header h1 {
                font-size: 2.5rem;
            }
            
            .cards-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .nav-tabs {
                padding: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .weather-details {
                grid-template-columns: 1fr;
            }
        }

        /* Section Styles */
        .section {
            margin-bottom: 4rem;
        }

        .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 3rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Hide all sections initially */
        .card-section {
            display: none;
        }

        .card-section.active {
            display: block;
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary);
        }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="grid-overlay"></div>

    <header class="main-header">
        <h1><i class="fas fa-layer-group me-3"></i>MTC Modern Card Collection</h1>
        <p>Advanced UI Components with Cutting-Edge Design</p>
    </header>

    <nav class="nav-tabs">
        <div class="nav-tab active" data-section="basic-matrix">Basic Matrix</div>
        <div class="nav-tab" data-section="icon-cards">Icon Cards</div>
        <div class="nav-tab" data-section="progress-cards">Progress Cards</div>
        <div class="nav-tab" data-section="stats-cards">Stats Cards</div>
        <div class="nav-tab" data-section="chart-cards">Chart Cards</div>
        <div class="nav-tab" data-section="profile-cards">Profile Cards</div>
        <div class="nav-tab" data-section="feature-cards">Feature Cards</div>
        <div class="nav-tab" data-section="activity-cards">Activity Cards</div>
        <div class="nav-tab" data-section="pricing-cards">Pricing Cards</div>
        <div class="nav-tab" data-section="alert-cards">Alert Cards</div>
        <div class="nav-tab" data-section="timeline-cards">Timeline Cards</div>
        <div class="nav-tab" data-section="team-cards">Team Cards</div>
        <div class="nav-tab" data-section="weather-cards">Weather Cards</div>
        <div class="nav-tab" data-section="music-cards">Music Cards</div>
    </nav>

    <div class="cards-container">
        <!-- Basic Matrix Cards Section -->
        <div id="basic-matrix" class="card-section active">
            <h2 class="section-title">Basic Matrix Cards</h2>
            <div class="cards-grid">
                <div class="modern-card matrix-card">
                    <div class="matrix-header">
                        <div class="matrix-title">SYSTEM STATUS</div>
                        <div class="matrix-status">ONLINE</div>
                    </div>
                    <div class="matrix-grid">
                        <div class="matrix-item">
                            <div class="matrix-label">CPU Usage</div>
                            <div class="matrix-value">67.3%</div>
                        </div>
                        <div class="matrix-item">
                            <div class="matrix-label">Memory</div>
                            <div class="matrix-value">8.2GB</div>
                        </div>
                        <div class="matrix-item">
                            <div class="matrix-label">Disk I/O</div>
                            <div class="matrix-value">142MB/s</div>
                        </div>
                        <div class="matrix-item">
                            <div class="matrix-label">Network</div>
                            <div class="matrix-value">1.2Gbps</div>
                        </div>
                    </div>
                    <div class="matrix-item">
                        <div class="matrix-label">Uptime</div>
                        <div class="matrix-value">15d 7h 32m</div>
                    </div>
                </div>

                <div class="modern-card matrix-card">
                    <div class="matrix-header">
                        <div class="matrix-title">DATABASE METRICS</div>
                        <div class="matrix-status">HEALTHY</div>
                    </div>
                    <div class="matrix-grid">
                        <div class="matrix-item">
                            <div class="matrix-label">Connections</div>
                            <div class="matrix-value">247</div>
                        </div>
                        <div class="matrix-item">
                            <div class="matrix-label">QPS</div>
                            <div class="matrix-value">1,847</div>
                        </div>
                        <div class="matrix-item">
                            <div class="matrix-label">Latency</div>
                            <div class="matrix-value">12ms</div>
                        </div>
                        <div class="matrix-item">
                            <div class="matrix-label">Cache Hit</div>
                            <div class="matrix-value">94.2%</div>
                        </div>
                    </div>
                    <div class="matrix-item">
                        <div class="matrix-label">Storage Used</div>
                        <div class="matrix-value">2.8TB / 4TB</div>
                    </div>
                </div>

                <div class="modern-card matrix-card">
                    <div class="matrix-header">
                        <div class="matrix-title">API PERFORMANCE</div>
                        <div class="matrix-status">OPTIMAL</div>
                    </div>
                    <div class="matrix-grid">
                        <div class="matrix-item">
                            <div class="matrix-label">Requests/min</div>
                            <div class="matrix-value">15,423</div>
                        </div>
                        <div class="matrix-item">
                            <div class="matrix-label">Avg Response</div>
                            <div class="matrix-value">89ms</div>
                        </div>
                        <div class="matrix-item">
                            <div class="matrix-label">Error Rate</div>
                            <div class="matrix-value">0.12%</div>
                        </div>
                        <div class="matrix-item">
                            <div class="matrix-label">P95 Latency</div>
                            <div class="matrix-value">234ms</div>
                        </div>
                    </div>
                    <div class="matrix-item">
                        <div class="matrix-label">Throughput</div>
                        <div class="matrix-value">847MB/s</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Icon Cards Section -->
        <div id="icon-cards" class="card-section">
            <h2 class="section-title">Icon Cards</h2>
            <div class="cards-grid">
                <div class="modern-card icon-card">
                    <div class="icon-container">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3 class="icon-title">Fast Deployment</h3>
                    <p class="icon-description">
                        Deploy your applications in seconds with our cutting-edge infrastructure and automated pipelines.
                    </p>
                </div>

                <div class="modern-card icon-card">
                    <div class="icon-container">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="icon-title">Enterprise Security</h3>
                    <p class="icon-description">
                        Military-grade encryption and advanced threat protection keep your data safe and secure.
                    </p>
                </div>

                <div class="modern-card icon-card">
                    <div class="icon-container">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="icon-title">Real-time Analytics</h3>
                    <p class="icon-description">
                        Get instant insights with powerful analytics and customizable dashboards for your business.
                    </p>
                </div>

                <div class="modern-card icon-card">
                    <div class="icon-container">
                        <i class="fas fa-cloud"></i>
                    </div>
                    <h3 class="icon-title">Cloud Integration</h3>
                    <p class="icon-description">
                        Seamlessly connect with all major cloud providers and services for maximum flexibility.
                    </p>
                </div>

                <div class="modern-card icon-card">
                    <div class="icon-container">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3 class="icon-title">Automation</h3>
                    <p class="icon-description">
                        Streamline your workflows with intelligent automation and AI-powered processes.
                    </p>
                </div>

                <div class="modern-card icon-card">
                    <div class="icon-container">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="icon-title">Team Collaboration</h3>
                    <p class="icon-description">
                        Work together efficiently with built-in collaboration tools and real-time communication.
                    </p>
                </div>
            </div>
        </div>

        <!-- Progress Cards Section -->
        <div id="progress-cards" class="card-section">
            <h2 class="section-title">Progress Cards</h2>
            <div class="cards-grid">
                <div class="modern-card progress-card">
                    <h3>Project Development</h3>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">Frontend</span>
                            <span class="progress-value">85%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 85%"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">Backend</span>
                            <span class="progress-value">72%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 72%"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">Database</span>
                            <span class="progress-value">90%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 90%"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">Testing</span>
                            <span class="progress-value">45%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 45%"></div>
                        </div>
                    </div>
                </div>

                <div class="modern-card progress-card">
                    <h3>Learning Progress</h3>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">JavaScript</span>
                            <span class="progress-value">92%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 92%"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">React</span>
                            <span class="progress-value">78%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 78%"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">Node.js</span>
                            <span class="progress-value">65%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 65%"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">MongoDB</span>
                            <span class="progress-value">83%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 83%"></div>
                        </div>
                    </div>
                </div>

                <div class="modern-card progress-card">
                    <h3>Sales Targets</h3>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">Q1 Target</span>
                            <span class="progress-value">110%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">Q2 Target</span>
                            <span class="progress-value">87%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 87%"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">Q3 Target</span>
                            <span class="progress-value">94%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 94%"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-label">Q4 Target</span>
                            <span class="progress-value">76%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 76%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards Section -->
        <div id="stats-cards" class="card-section">
            <h2 class="section-title">Stats Cards</h2>
            <div class="cards-grid">
                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Revenue Overview</h3>
                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div class="stat-number">$2.4M</div>
                            <div class="stat-label">Total Revenue</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="stat-number">+23%</div>
                            <div class="stat-label">Growth Rate</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-number">1,847</div>
                            <div class="stat-label">Active Users</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="stat-number">324</div>
                            <div class="stat-label">Orders Today</div>
                        </div>
                    </div>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">User Engagement</h3>
                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="stat-number">45.2K</div>
                            <div class="stat-label">Page Views</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-number">4:32</div>
                            <div class="stat-label">Avg. Session</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <div class="stat-number">68.4%</div>
                            <div class="stat-label">Bounce Rate</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="stat-number">82%</div>
                            <div class="stat-label">Mobile Users</div>
                        </div>
                    </div>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">System Performance</h3>
                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            <div class="stat-number">99.9%</div>
                            <div class="stat-label">Uptime</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div class="stat-number">1.2s</div>
                            <div class="stat-label">Load Time</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-server"></i>
                            </div>
                            <div class="stat-number">24</div>
                            <div class="stat-label">Servers</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <div class="stat-number">98.7%</div>
                            <div class="stat-label">DB Health</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Cards Section -->
        <div id="chart-cards" class="card-section">
            <h2 class="section-title">Chart Cards</h2>
            <div class="cards-grid">
                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Sales Analytics</h3>
                    <div class="chart-container">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">User Growth</h3>
                    <div class="chart-container">
                        <canvas id="userChart"></canvas>
                    </div>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Performance Metrics</h3>
                    <div class="chart-container">
                        <canvas id="performanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Cards Section -->
        <div id="profile-cards" class="card-section">
            <h2 class="section-title">Profile Cards</h2>
            <div class="cards-grid">
                <div class="modern-card profile-card">
                    <div class="profile-avatar">
                        <img src="https://picsum.photos/seed/user1/150/150.jpg" alt="Profile">
                    </div>
                    <h3 class="profile-name">Sarah Johnson</h3>
                    <p class="profile-role">Senior Frontend Developer</p>
                    <p class="text-gray-400 mb-4">
                        Passionate about creating beautiful and functional user interfaces with modern web technologies.
                    </p>
                    <div class="profile-stats">
                        <div class="profile-stat">
                            <div class="profile-stat-number">127</div>
                            <div class="profile-stat-label">Projects</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-number">4.9</div>
                            <div class="profile-stat-label">Rating</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-number">98%</div>
                            <div class="profile-stat-label">Success</div>
                        </div>
                    </div>
                </div>

                <div class="modern-card profile-card">
                    <div class="profile-avatar">
                        <img src="https://picsum.photos/seed/user2/150/150.jpg" alt="Profile">
                    </div>
                    <h3 class="profile-name">Michael Chen</h3>
                    <p class="profile-role">Full Stack Engineer</p>
                    <p class="text-gray-400 mb-4">
                        Expert in building scalable web applications and leading development teams to deliver exceptional results.
                    </p>
                    <div class="profile-stats">
                        <div class="profile-stat">
                            <div class="profile-stat-number">89</div>
                            <div class="profile-stat-label">Projects</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-number">4.8</div>
                            <div class="profile-stat-label">Rating</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-number">96%</div>
                            <div class="profile-stat-label">Success</div>
                        </div>
                    </div>
                </div>

                <div class="modern-card profile-card">
                    <div class="profile-avatar">
                        <img src="https://picsum.photos/seed/user3/150/150.jpg" alt="Profile">
                    </div>
                    <h3 class="profile-name">Emily Rodriguez</h3>
                    <p class="profile-role">UI/UX Designer</p>
                    <p class="text-gray-400 mb-4">
                        Creative designer focused on crafting intuitive and visually stunning user experiences across all platforms.
                    </p>
                    <div class="profile-stats">
                        <div class="profile-stat">
                            <div class="profile-stat-number">156</div>
                            <div class="profile-stat-label">Projects</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-number">5.0</div>
                            <div class="profile-stat-label">Rating</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-number">99%</div>
                            <div class="profile-stat-label">Success</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feature Cards Section -->
        <div id="feature-cards" class="card-section">
            <h2 class="section-title">Feature Cards</h2>
            <div class="cards-grid">
                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Platform Features</h3>
                    <ul class="feature-list">
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Lightning Fast</div>
                                <div class="feature-description">Optimized for speed and performance</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Secure by Default</div>
                                <div class="feature-description">Enterprise-grade security measures</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-expand-arrows-alt"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Scalable Architecture</div>
                                <div class="feature-description">Grow from startup to enterprise</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-plug"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Easy Integration</div>
                                <div class="feature-description">Connect with your favorite tools</div>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Developer Tools</h3>
                    <ul class="feature-list">
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-code"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Smart Code Editor</div>
                                <div class="feature-description">AI-powered code completion</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-bug"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Advanced Debugger</div>
                                <div class="feature-description">Real-time error detection</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-git-alt"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Version Control</div>
                                <div class="feature-description">Seamless Git integration</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-terminal"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Command Line Tools</div>
                                <div class="feature-description">Powerful CLI interface</div>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Analytics Suite</h3>
                    <ul class="feature-list">
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Real-time Dashboard</div>
                                <div class="feature-description">Live data visualization</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-brain"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">AI Insights</div>
                                <div class="feature-description">Predictive analytics</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-file-export"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Export Reports</div>
                                <div class="feature-description">Multiple format support</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div class="feature-text">
                                <div class="feature-title">Smart Alerts</div>
                                <div class="feature-description">Custom notifications</div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Activity Cards Section -->
        <div id="activity-cards" class="card-section">
            <h2 class="section-title">Activity Cards</h2>
            <div class="cards-grid">
                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Recent Activity</h3>
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-time">2 min ago</div>
                            <div class="activity-content">
                                <div class="activity-title">New user registration</div>
                                <div class="activity-description">John Doe signed up for the platform</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">15 min ago</div>
                            <div class="activity-content">
                                <div class="activity-title">Payment processed</div>
                                <div class="activity-description">Invoice #1234 has been paid</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">1 hour ago</div>
                            <div class="activity-content">
                                <div class="activity-title">System update</div>
                                <div class="activity-description">Security patches applied successfully</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">3 hours ago</div>
                            <div class="activity-content">
                                <div class="activity-title">New comment</div>
                                <div class="activity-description">Sarah replied on your post</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">5 hours ago</div>
                            <div class="activity-content">
                                <div class="activity-title">Backup completed</div>
                                <div class="activity-description">Daily backup finished successfully</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">System Logs</h3>
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-time">10:23:45</div>
                            <div class="activity-content">
                                <div class="activity-title">INFO</div>
                                <div class="activity-description">User session started for user@example.com</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">10:22:31</div>
                            <div class="activity-content">
                                <div class="activity-title">WARN</div>
                                <div class="activity-description">High memory usage detected on server-01</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">10:20:15</div>
                            <div class="activity-content">
                                <div class="activity-title">ERROR</div>
                                <div class="activity-description">Database connection timeout</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">10:18:42</div>
                            <div class="activity-content">
                                <div class="activity-title">INFO</div>
                                <div class="activity-description">Cron job executed successfully</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">10:15:30</div>
                            <div class="activity-content">
                                <div class="activity-title">DEBUG</div>
                                <div class="activity-description">API request processed in 234ms</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Project Updates</h3>
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-time">Today</div>
                            <div class="activity-content">
                                <div class="activity-title">Milestone reached</div>
                                <div class="activity-description">Beta version released to testing team</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">Yesterday</div>
                            <div class="activity-content">
                                <div class="activity-title">Code review</div>
                                <div class="activity-description">Pull request #245 merged after review</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">2 days ago</div>
                            <div class="activity-content">
                                <div class="activity-title">Bug fix</div>
                                <div class="activity-description">Critical security vulnerability patched</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">3 days ago</div>
                            <div class="activity-content">
                                <div class="activity-title">Feature added</div>
                                <div class="activity-description">Dark mode implementation completed</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-time">1 week ago</div>
                            <div class="activity-content">
                                <div class="activity-title">Planning</div>
                                <div class="activity-description">Sprint planning for Q4 completed</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing Cards Section -->
        <div id="pricing-cards" class="card-section">
            <h2 class="section-title">Pricing Cards</h2>
            <div class="cards-grid">
                <div class="modern-card">
                    <div class="pricing-header">
                        <h3 class="pricing-title">Starter</h3>
                        <div class="pricing-price">$29<span class="pricing-period">/month</span></div>
                    </div>
                    <ul class="pricing-features">
                        <li class="pricing-feature"><i class="fas fa-check"></i> Up to 5 users</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> 10GB storage</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> Basic analytics</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> Email support</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> Mobile app access</li>
                    </ul>
                    <button class="pricing-button">Get Started</button>
                </div>

                <div class="modern-card">
                    <div class="pricing-header">
                        <h3 class="pricing-title">Professional</h3>
                        <div class="pricing-price">$99<span class="pricing-period">/month</span></div>
                    </div>
                    <ul class="pricing-features">
                        <li class="pricing-feature"><i class="fas fa-check"></i> Up to 25 users</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> 100GB storage</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> Advanced analytics</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> Priority support</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> API access</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> Custom integrations</li>
                    </ul>
                    <button class="pricing-button">Start Free Trial</button>
                </div>

                <div class="modern-card">
                    <div class="pricing-header">
                        <h3 class="pricing-title">Enterprise</h3>
                        <div class="pricing-price">$299<span class="pricing-period">/month</span></div>
                    </div>
                    <ul class="pricing-features">
                        <li class="pricing-feature"><i class="fas fa-check"></i> Unlimited users</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> Unlimited storage</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> Full analytics suite</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> 24/7 dedicated support</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> Advanced security</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> Custom development</li>
                        <li class="pricing-feature"><i class="fas fa-check"></i> SLA guarantee</li>
                    </ul>
                    <button class="pricing-button">Contact Sales</button>
                </div>
            </div>
        </div>

        <!-- Alert Cards Section -->
        <div id="alert-cards" class="card-section">
            <h2 class="section-title">Alert Cards</h2>
            <div class="cards-grid">
                <div class="modern-card alert-card">
                    <div class="alert-header">
                        <div class="alert-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="alert-title">System Warning</div>
                    </div>
                    <div class="alert-message">
                        High memory usage detected on your server. Current usage is at 87% which is above the recommended threshold. Please consider upgrading your plan or optimizing your resource usage.
                    </div>
                    <div class="alert-actions">
                        <button class="alert-button primary">Optimize Now</button>
                        <button class="alert-button secondary">Dismiss</button>
                    </div>
                </div>

                <div class="modern-card alert-card" style="border-left-color: var(--success);">
                    <div class="alert-header">
                        <div class="alert-icon" style="color: var(--success);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="alert-title">Success</div>
                    </div>
                    <div class="alert-message">
                        Your deployment has been completed successfully! All services are running normally and your application is now live. The entire process took just 2 minutes and 34 seconds.
                    </div>
                    <div class="alert-actions">
                        <button class="alert-button primary">View Application</button>
                        <button class="alert-button secondary">View Logs</button>
                    </div>
                </div>

                <div class="modern-card alert-card" style="border-left-color: var(--primary);">
                    <div class="alert-header">
                        <div class="alert-icon" style="color: var(--primary);">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="alert-title">Information</div>
                    </div>
                    <div class="alert-message">
                        A new update is available for your application. This update includes important security patches and performance improvements. We recommend updating as soon as possible.
                    </div>
                    <div class="alert-actions">
                        <button class="alert-button primary">Update Now</button>
                        <button class="alert-button secondary">Schedule Later</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline Cards Section -->
        <div id="timeline-cards" class="card-section">
            <h2 class="section-title">Timeline Cards</h2>
            <div class="cards-grid">
                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Project Timeline</h3>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">Jan 15, 2024</div>
                                <div class="timeline-title">Project Kickoff</div>
                                <div class="timeline-description">Initial planning and team formation completed</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">Feb 28, 2024</div>
                                <div class="timeline-title">Design Phase</div>
                                <div class="timeline-description">UI/UX designs and prototypes approved</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">Apr 10, 2024</div>
                                <div class="timeline-title">Development Start</div>
                                <div class="timeline-description">Core development phase begins</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">Jun 20, 2024</div>
                                <div class="timeline-title">Beta Release</div>
                                <div class="timeline-description">First beta version released to testers</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Company Milestones</h3>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">2018</div>
                                <div class="timeline-title">Founded</div>
                                <div class="timeline-description">Company established with 5 employees</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">2020</div>
                                <div class="timeline-title">Series A</div>
                                <div class="timeline-description">Raised $5M in Series A funding</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">2022</div>
                                <div class="timeline-title">International Expansion</div>
                                <div class="timeline-description">Opened offices in 3 new countries</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">2024</div>
                                <div class="timeline-title">IPO</div>
                                <div class="timeline-description">Successfully went public on NASDAQ</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Product Roadmap</h3>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">Q1 2024</div>
                                <div class="timeline-title">Mobile App</div>
                                <div class="timeline-description">Native iOS and Android applications</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">Q2 2024</div>
                                <div class="timeline-title">AI Features</div>
                                <div class="timeline-description">Machine learning and AI integration</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">Q3 2024</div>
                                <div class="timeline-title">Enterprise Tools</div>
                                <div class="timeline-description">Advanced enterprise features</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">Q4 2024</div>
                                <div class="timeline-title">Global Launch</div>
                                <div class="timeline-description">Worldwide product availability</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Cards Section -->
        <div id="team-cards" class="card-section">
            <h2 class="section-title">Team Cards</h2>
            <div class="cards-grid">
                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Development Team</h3>
                    <p class="text-gray-400 mb-4">Our talented developers working together to build amazing products.</p>
                    <div class="team-members">
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/dev1/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Alex Kim</div>
                                <div class="team-member-role">Lead Developer</div>
                            </div>
                        </div>
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/dev2/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Lisa Wang</div>
                                <div class="team-member-role">Frontend Specialist</div>
                            </div>
                        </div>
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/dev3/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">David Park</div>
                                <div class="team-member-role">Backend Engineer</div>
                            </div>
                        </div>
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/dev4/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Emma Chen</div>
                                <div class="team-member-role">Full Stack Developer</div>
                            </div>
                        </div>
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/dev5/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Ryan Liu</div>
                                <div class="team-member-role">DevOps Engineer</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Design Team</h3>
                    <p class="text-gray-400 mb-4">Creative minds crafting beautiful and intuitive user experiences.</p>
                    <div class="team-members">
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/design1/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Sophie Turner</div>
                                <div class="team-member-role">Design Lead</div>
                            </div>
                        </div>
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/design2/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">James Wilson</div>
                                <div class="team-member-role">UI Designer</div>
                            </div>
                        </div>
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/design3/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Maya Patel</div>
                                <div class="team-member-role">UX Researcher</div>
                            </div>
                        </div>
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/design4/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Oliver Brown</div>
                                <div class="team-member-role">Visual Designer</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modern-card">
                    <h3 class="text-xl font-bold mb-4">Management Team</h3>
                    <p class="text-gray-400 mb-4">Experienced leaders guiding our company to success.</p>
                    <div class="team-members">
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/mgmt1/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Jennifer Lee</div>
                                <div class="team-member-role">CEO</div>
                            </div>
                        </div>
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/mgmt2/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Michael Zhang</div>
                                <div class="team-member-role">CTO</div>
                            </div>
                        </div>
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/mgmt3/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Rachel Green</div>
                                <div class="team-member-role">CFO</div>
                            </div>
                        </div>
                        <div class="team-member">
                            <img src="https://picsum.photos/seed/mgmt4/32/32.jpg" alt="Team member" class="team-member-avatar">
                            <div>
                                <div class="team-member-name">Tom Anderson</div>
                                <div class="team-member-role">COO</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Weather Cards Section -->
        <div id="weather-cards" class="card-section">
            <h2 class="section-title">Weather Cards</h2>
            <div class="cards-grid">
                <div class="modern-card">
                    <div class="weather-header">
                        <div class="weather-location">San Francisco</div>
                        <div class="weather-date">Monday, Dec 18</div>
                    </div>
                    <div class="weather-main">
                        <div class="weather-icon">
                            <i class="fas fa-sun"></i>
                        </div>
                        <div class="weather-temp">72°F</div>
                        <div class="weather-description">Sunny</div>
                    </div>
                    <div class="weather-details">
                        <div class="weather-detail">
                            <div class="weather-detail-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="weather-detail-value">10 mi</div>
                            <div class="weather-detail-label">Visibility</div>
                        </div>
                        <div class="weather-detail">
                            <div class="weather-detail-icon">
                                <i class="fas fa-tint"></i>
                            </div>
                            <div class="weather-detail-value">45%</div>
                            <div class="weather-detail-label">Humidity</div>
                        </div>
                        <div class="weather-detail">
                            <div class="weather-detail-icon">
                                <i class="fas fa-wind"></i>
                            </div>
                            <div class="weather-detail-value">8 mph</div>
                            <div class="weather-detail-label">Wind Speed</div>
                        </div>
                    </div>
                </div>

                <div class="modern-card">
                    <div class="weather-header">
                        <div class="weather-location">New York</div>
                        <div class="weather-date">Monday, Dec 18</div>
                    </div>
                    <div class="weather-main">
                        <div class="weather-icon">
                            <i class="fas fa-cloud-rain"></i>
                        </div>
                        <div class="weather-temp">58°F</div>
                        <div class="weather-description">Rainy</div>
                    </div>
                    <div class="weather-details">
                        <div class="weather-detail">
                            <div class="weather-detail-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="weather-detail-value">5 mi</div>
                            <div class="weather-detail-label">Visibility</div>
                        </div>
                        <div class="weather-detail">
                            <div class="weather-detail-icon">
                                <i class="fas fa-tint"></i>
                            </div>
                            <div class="weather-detail-value">78%</div>
                            <div class="weather-detail-label">Humidity</div>
                        </div>
                        <div class="weather-detail">
                            <div class="weather-detail-icon">
                                <i class="fas fa-wind"></i>
                            </div>
                            <div class="weather-detail-value">15 mph</div>
                            <div class="weather-detail-label">Wind Speed</div>
                        </div>
                    </div>
                </div>

                <div class="modern-card">
                    <div class="weather-header">
                        <div class="weather-location">London</div>
                        <div class="weather-date">Monday, Dec 18</div>
                    </div>
                    <div class="weather-main">
                        <div class="weather-icon">
                            <i class="fas fa-cloud"></i>
                        </div>
                        <div class="weather-temp">48°F</div>
                        <div class="weather-description">Cloudy</div>
                    </div>
                    <div class="weather-details">
                        <div class="weather-detail">
                            <div class="weather-detail-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="weather-detail-value">8 mi</div>
                            <div class="weather-detail-label">Visibility</div>
                        </div>
                        <div class="weather-detail">
                            <div class="weather-detail-icon">
                                <i class="fas fa-tint"></i>
                            </div>
                            <div class="weather-detail-value">62%</div>
                            <div class="weather-detail-label">Humidity</div>
                        </div>
                        <div class="weather-detail">
                            <div class="weather-detail-icon">
                                <i class="fas fa-wind"></i>
                            </div>
                            <div class="weather-detail-value">12 mph</div>
                            <div class="weather-detail-label">Wind Speed</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Music Cards Section -->
        <div id="music-cards" class="card-section">
            <h2 class="section-title">Music Cards</h2>
            <div class="cards-grid">
                <div class="modern-card music-player">
                    <div class="music-album">
                        <img src="https://picsum.photos/seed/album1/200/200.jpg" alt="Album cover">
                    </div>
                    <div class="music-info">
                        <div class="music-title">Midnight Dreams</div>
                        <div class="music-artist">Luna Echo</div>
                    </div>
                    <div class="music-controls">
                        <button class="music-control">
                            <i class="fas fa-step-backward"></i>
                        </button>
                        <button class="music-control play">
                            <i class="fas fa-play"></i>
                        </button>
                        <button class="music-control">
                            <i class="fas fa-step-forward"></i>
                        </button>
                    </div>
                    <div class="music-progress">
                        <div class="music-progress-bar">
                            <div class="music-progress-fill"></div>
                        </div>
                        <div class="music-time">
                            <span>2:15</span>
                            <span>4:32</span>
                        </div>
                    </div>
                </div>

                <div class="modern-card music-player">
                    <div class="music-album">
                        <img src="https://picsum.photos/seed/album2/200/200.jpg" alt="Album cover">
                    </div>
                    <div class="music-info">
                        <div class="music-title">Electric Pulse</div>
                        <div class="music-artist">Neon Waves</div>
                    </div>
                    <div class="music-controls">
                        <button class="music-control">
                            <i class="fas fa-step-backward"></i>
                        </button>
                        <button class="music-control play">
                            <i class="fas fa-pause"></i>
                        </button>
                        <button class="music-control">
                            <i class="fas fa-step-forward"></i>
                        </button>
                    </div>
                    <div class="music-progress">
                        <div class="music-progress-bar">
                            <div class="music-progress-fill" style="width: 65%"></div>
                        </div>
                        <div class="music-time">
                            <span>3:28</span>
                            <span>5:21</span>
                        </div>
                    </div>
                </div>

                <div class="modern-card music-player">
                    <div class="music-album">
                        <img src="https://picsum.photos/seed/album3/200/200.jpg" alt="Album cover">
                    </div>
                    <div class="music-info">
                        <div class="music-title">Ocean Breeze</div>
                        <div class="music-artist">Coastal Vibes</div>
                    </div>
                    <div class="music-controls">
                        <button class="music-control">
                            <i class="fas fa-step-backward"></i>
                        </button>
                        <button class="music-control">
                            <i class="fas fa-play"></i>
                        </button>
                        <button class="music-control">
                            <i class="fas fa-step-forward"></i>
                        </button>
                    </div>
                    <div class="music-progress">
                        <div class="music-progress-bar">
                            <div class="music-progress-fill" style="width: 20%"></div>
                        </div>
                        <div class="music-time">
                            <span>1:05</span>
                            <span>3:45</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab Navigation
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.nav-tab');
            const sections = document.querySelectorAll('.card-section');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const targetSection = this.getAttribute('data-section');
                    
                    // Remove active class from all tabs and sections
                    tabs.forEach(t => t.classList.remove('active'));
                    sections.forEach(s => s.classList.remove('active'));
                    
                    // Add active class to clicked tab and corresponding section
                    this.classList.add('active');
                    document.getElementById(targetSection).classList.add('active');
                    
                    // Initialize charts if chart section is selected
                    if (targetSection === 'chart-cards') {
                        setTimeout(initializeCharts, 100);
                    }
                });
            });

            // Initialize charts on page load if chart section is active
            if (document.getElementById('chart-cards').classList.contains('active')) {
                initializeCharts();
            }

            // Animate progress bars on scroll
            const observerOptions = {
                threshold: 0.5,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const progressFills = entry.target.querySelectorAll('.progress-fill');
                        progressFills.forEach(fill => {
                            const width = fill.style.width;
                            fill.style.width = '0%';
                            setTimeout(() => {
                                fill.style.width = width;
                            }, 100);
                        });
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.progress-card').forEach(card => {
                observer.observe(card);
            });
        });

        // Initialize Charts
        function initializeCharts() {
            // Sales Chart
            const salesCtx = document.getElementById('salesChart');
            if (salesCtx && !salesCtx.chart) {
                salesCtx.chart = new Chart(salesCtx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Sales',
                            data: [65, 78, 90, 81, 96, 105],
                            borderColor: '#6366f1',
                            backgroundColor: 'rgba(99, 102, 241, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                labels: {
                                    color: '#ffffff'
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: { color: '#ffffff' },
                                grid: { color: 'rgba(255, 255, 255, 0.1)' }
                            },
                            y: {
                                ticks: { color: '#ffffff' },
                                grid: { color: 'rgba(255, 255, 255, 0.1)' }
                            }
                        }
                    }
                });
            }

            // User Growth Chart
            const userCtx = document.getElementById('userChart');
            if (userCtx && !userCtx.chart) {
                userCtx.chart = new Chart(userCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'New Users',
                            data: [120, 190, 300, 500, 420, 380],
                            backgroundColor: '#ec4899'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                labels: {
                                    color: '#ffffff'
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: { color: '#ffffff' },
                                grid: { color: 'rgba(255, 255, 255, 0.1)' }
                            },
                            y: {
                                ticks: { color: '#ffffff' },
                                grid: { color: 'rgba(255, 255, 255, 0.1)' }
                            }
                        }
                    }
                });
            }

            // Performance Chart
            const performanceCtx = document.getElementById('performanceChart');
            if (performanceCtx && !performanceCtx.chart) {
                performanceCtx.chart = new Chart(performanceCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['CPU', 'Memory', 'Disk', 'Network'],
                        datasets: [{
                            data: [30, 25, 20, 25],
                            backgroundColor: ['#6366f1', '#ec4899', '#06b6d4', '#10b981']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                labels: {
                                    color: '#ffffff'
                                }
                            }
                        }
                    }
                });
            }
        }

        // Music Player Controls
        document.addEventListener('click', function(e) {
            if (e.target.closest('.music-control.play')) {
                const button = e.target.closest('.music-control.play');
                const icon = button.querySelector('i');
                
                if (icon.classList.contains('fa-play')) {
                    icon.classList.remove('fa-play');
                    icon.classList.add('fa-pause');
                } else {
                    icon.classList.remove('fa-pause');
                    icon.classList.add('fa-play');
                }
            }
        });

        // Add hover effects to cards
        document.querySelectorAll('.modern-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</body>
</html>
