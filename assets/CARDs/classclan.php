<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MTC Cards View - Premium Clash Style Design</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --border-radius-size: 16px;
            --barbarian: #EC9B3B;
            --archer: #EE5487;
            --giant: #F6901A;
            --goblin: #82BB30;
            --wizard: #4FACFF;
            
            /* Premium Color Palette */
            --primary-premium: #7C3AED;
            --primary-vibrant: #8B5CF6;
            --primary-glow: #A78BFA;
            
            --secondary-premium: #0891B2;
            --secondary-vibrant: #06B6D4;
            --secondary-glow: #22D3EE;
            
            --accent-premium: #DC2626;
            --accent-vibrant: #EF4444;
            --accent-glow: #F87171;
            
            --success-premium: #059669;
            --success-vibrant: #10B981;
            --success-glow: #34D399;
            
            --warning-premium: #D97706;
            --warning-vibrant: #F59E0B;
            --warning-glow: #FBBF24;
            
            --info-premium: #2563EB;
            --info-vibrant: #3B82F6;
            --info-glow: #60A5FA;
            
            --legendary: #FFD700;
            --epic: #A855F7;
            --rare: #3B82F6;
            --common: #6B7280;
            
            /* Enhanced Shadows */
            --shadow-premium: 0 8px 32px -8px rgba(0, 0, 0, 0.3);
            --shadow-glow: 0 0 32px rgba(124, 58, 237, 0.4);
            --shadow-inner: inset 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        *, *:before, *:after {
            box-sizing: border-box;
        }

        body {
            background: 
                radial-gradient(circle at 20% 50%, rgba(124, 58, 237, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(8, 145, 178, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(220, 38, 38, 0.2) 0%, transparent 50%),
                linear-gradient(135deg, #0F0F23 0%, #1A1A2E 50%, #16213E 100%);
            background-attachment: fixed;
            font-family: 'Lato', Arial, sans-serif;
            color: #E5E7EB;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated Background Particles */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(2px 2px at 20px 30px, rgba(124, 58, 237, 0.3), transparent),
                radial-gradient(2px 2px at 40px 70px, rgba(8, 145, 178, 0.3), transparent),
                radial-gradient(1px 1px at 90px 40px, rgba(220, 38, 38, 0.3), transparent),
                radial-gradient(1px 1px at 130px 80px, rgba(5, 150, 105, 0.3), transparent),
                radial-gradient(2px 2px at 160px 30px, rgba(217, 119, 6, 0.3), transparent);
            background-repeat: repeat;
            background-size: 200px 100px;
            animation: particleFloat 20s linear infinite;
            pointer-events: none;
            z-index: 1;
        }

        @keyframes particleFloat {
            0% { transform: translateY(0px) translateX(0px); }
            100% { transform: translateY(-100px) translateX(50px); }
        }

        .page-header {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
            z-index: 10;
        }

        .page-header h1 {
            font-family: 'Orbitron', monospace;
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 15px;
            background: linear-gradient(45deg, var(--legendary), var(--epic), var(--rare));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 
                0 0 32px rgba(255, 215, 0, 0.5),
                0 0 64px rgba(168, 85, 247, 0.3);
            animation: titleGlow 3s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            0% { filter: brightness(1) drop-shadow(0 0 20px rgba(255, 215, 0, 0.5)); }
            100% { filter: brightness(1.2) drop-shadow(0 0 40px rgba(168, 85, 247, 0.8)); }
        }

        .page-header p {
            font-size: 1.4rem;
            font-weight: 400;
            color: var(--secondary-glow);
            text-shadow: 0 2px 8px rgba(8, 145, 178, 0.5);
        }

        .section-title {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.1), rgba(8, 145, 178, 0.1));
            backdrop-filter: blur(20px);
            border: 2px solid rgba(124, 58, 237, 0.3);
            border-radius: 20px;
            padding: 25px 40px;
            margin: 50px 0 30px 0;
            color: var(--primary-glow);
            font-weight: 700;
            font-size: 1.5rem;
            font-family: 'Orbitron', monospace;
            box-shadow: 
                var(--shadow-premium),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
            text-align: center;
            justify-content: center;
            position: relative;
            z-index: 10;
            transition: all 0.3s ease;
        }

        .section-title::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, var(--primary-vibrant), var(--secondary-vibrant), var(--accent-vibrant));
            border-radius: 20px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .section-title:hover::before {
            opacity: 0.7;
        }

        .section-title i {
            font-size: 1.8rem;
            color: var(--legendary);
            text-shadow: 0 0 16px rgba(255, 215, 0, 0.8);
        }

        .slide-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 50px;
            max-width: 1600px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            z-index: 10;
        }

        .wrapper {
          padding-top: 20px;
          padding-bottom: 20px;
          position: relative;
        }
        .icon-card-modern.primary .card-icon-modern {
            background: linear-gradient(135deg, var(--primary-pale), var(--primary-light));
            color: #080de6;
        }

        .clash-card {
          background: linear-gradient(145deg, #1F2937, #111827);
          width: 320px;
          height: 520px;
          display: inline-block;
          margin: auto;
          border-radius: var(--border-radius-size);
          position: relative;
          text-align: center;
          box-shadow: 
              var(--shadow-premium),
              inset 0 1px 0 rgba(255, 255, 255, 0.1);
          z-index: 5;
          border: 2px solid rgba(255, 255, 255, 0.1);
          transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
          overflow: hidden;
        }

        .clash-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--legendary), var(--epic));
            opacity: 0;
            transition: all 0.3s ease;
        }

        .clash-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 
                var(--shadow-glow),
                var(--shadow-premium),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 215, 0, 0.5);
        }

        .clash-card:hover::before {
            opacity: 1;
            height: 6px;
        }

        .clash-card__image {
          position: relative;
          height: 200px;
          margin-bottom: 25px;
          border-top-left-radius: var(--border-radius-size);
          border-top-right-radius: var(--border-radius-size);
          overflow: hidden;
        }

        .clash-card__image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.2), rgba(0,0,0,0.4));
            pointer-events: none;
        }

        /* Premium Card Images with Enhanced Gradients */
        .clash-card__image--technician {
          background: linear-gradient(135deg, var(--primary-premium), var(--primary-vibrant));
          position: relative;
        }

        .clash-card__image--machine {
          background: linear-gradient(135deg, var(--secondary-premium), var(--secondary-vibrant));
          position: relative;
        }

        .clash-card__image--downtime {
          background: linear-gradient(135deg, var(--warning-premium), var(--warning-vibrant));
          position: relative;
        }

        .clash-card__image--performance {
          background: linear-gradient(135deg, var(--success-premium), var(--success-vibrant));
          position: relative;
        }

        .clash-card__image--maintenance {
          background: linear-gradient(135deg, var(--info-premium), var(--info-vibrant));
          position: relative;
        }

        .clash-card__image i {
            font-size: 80px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: all 0.3s ease;
            filter: drop-shadow(0 8px 16px rgba(0,0,0,0.4));
            z-index: 2;
        }

        .clash-card__image--technician i {
            color: var(--primary-glow);
            text-shadow: 0 0 32px rgba(124, 58, 237, 0.8);
        }

        .clash-card__image--machine i {
            color: var(--secondary-glow);
            text-shadow: 0 0 32px rgba(8, 145, 178, 0.8);
        }

        .clash-card__image--downtime i {
            color: var(--warning-glow);
            text-shadow: 0 0 32px rgba(217, 119, 6, 0.8);
        }

        .clash-card__image--performance i {
            color: var(--success-glow);
            text-shadow: 0 0 32px rgba(5, 150, 105, 0.8);
        }

        .clash-card__image--maintenance i {
            color: var(--info-glow);
            text-shadow: 0 0 32px rgba(37, 99, 235, 0.8);
        }

        .clash-card:hover .clash-card__image i {
            transform: translate(-50%, -50%) scale(1.2);
        }

        .clash-card__level {
          text-transform: uppercase;
          font-size: 14px;
          font-weight: 700;
          margin-bottom: 8px;
          font-family: 'Orbitron', monospace;
          letter-spacing: 2px;
          text-shadow: 0 2px 8px currentColor;
        }

        .clash-card__level--technician {
          color: var(--primary-glow);
        }

        .clash-card__level--machine {
          color: var(--secondary-glow);
        }

        .clash-card__level--downtime {
          color: var(--warning-glow);
        }

        .clash-card__level--performance {
          color: var(--success-glow);
        }

        .clash-card__level--maintenance {
          color: var(--info-glow);
        }

        .clash-card__unit-name {
          font-size: 28px;
          color: white;
          font-weight: 900;
          margin-bottom: 12px;
          font-family: 'Orbitron', monospace;
          text-transform: uppercase;
          letter-spacing: 1px;
          text-shadow: 0 4px 12px rgba(0,0,0,0.5);
        }

        .clash-card__unit-description {
          padding: 0 25px;
          margin-bottom: 20px;  
          font-size: 13px;
          line-height: 1.6;
          color: #9CA3AF;
          height: 80px;
          overflow: hidden;
          display: -webkit-box;
          -webkit-line-clamp: 3;
          -webkit-box-orient: vertical;
        }

        /* Premium Stats with Enhanced Colors */
        .clash-card__unit-stats--technician {
          background: linear-gradient(135deg, var(--primary-premium), var(--primary-vibrant));
          border-top: 2px solid rgba(255, 255, 255, 0.2);
          
          .one-third {
             border-right: 1px solid rgba(255, 255, 255, 0.2);
          }
        }

        .clash-card__unit-stats--machine {
          background: linear-gradient(135deg, var(--secondary-premium), var(--secondary-vibrant));
          border-top: 2px solid rgba(255, 255, 255, 0.2);
          
          .one-third {
             border-right: 1px solid rgba(255, 255, 255, 0.2);
          }
        }

        .clash-card__unit-stats--downtime {
          background: linear-gradient(135deg, var(--warning-premium), var(--warning-vibrant));
          border-top: 2px solid rgba(255, 255, 255, 0.2);
          
          .one-third {
             border-right: 1px solid rgba(255, 255, 255, 0.2);
          }
        }

        .clash-card__unit-stats--performance {
          background: linear-gradient(135deg, var(--success-premium), var(--success-vibrant));
          border-top: 2px solid rgba(255, 255, 255, 0.2);
          
          .one-third {
             border-right: 1px solid rgba(255, 255, 255, 0.2);
          }
        }

        .clash-card__unit-stats--maintenance {
          background: linear-gradient(135deg, var(--info-premium), var(--info-vibrant));
          border-top: 2px solid rgba(255, 255, 255, 0.2);
          
          .one-third {
             border-right: 1px solid rgba(255, 255, 255, 0.2);
          }
        }

        .clash-card__unit-stats {
          color: white;
          font-weight: 700;
          border-bottom-left-radius: var(--border-radius-size);
          border-bottom-right-radius: var(--border-radius-size);
          position: absolute;
          bottom: 0;
          left: 0;
          right: 0;
          height: 90px;
          display: flex;
          
          .one-third {
            width: 33.33%;
            float: left;
            padding: 15px 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            transition: all 0.3s ease;
          }

          .one-third:hover {
                background: rgba(255, 255, 255, 0.1);
          }
          
          sup {
            position: absolute;
            top: 8px; 
            right: 15px;
            font-size: 40%;
            font-weight: 400;
            opacity: 0.8;
          }
          
          .stat {
            font-size: 26px;
            font-weight: 900;
            margin-bottom: 5px;
            font-family: 'Orbitron', monospace;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
          }
          
          .stat-value {
            text-transform: uppercase;
            font-weight: 400;
            font-size: 11px;
            letter-spacing: 1px;
            opacity: 0.9;
          }

          .no-border {
            border-right: none;
          }
        }

        .clearfix:after {
            visibility: hidden;
            display: block;
            font-size: 0;
            content: " ";
            clear: both;
            height: 0;
        }

        /* Rarity Badges */
        .rarity-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.8);
            color: var(--legendary);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: 1px solid var(--legendary);
            font-family: 'Orbitron', monospace;
            z-index: 10;
        }

        .rarity-legendary {
            color: var(--legendary);
            border-color: var(--legendary);
            box-shadow: 0 0 16px rgba(255, 215, 0, 0.5);
        }

        .rarity-epic {
            color: var(--epic);
            border-color: var(--epic);
            box-shadow: 0 0 16px rgba(168, 85, 247, 0.5);
        }

        .rarity-rare {
            color: var(--rare);
            border-color: var(--rare);
            box-shadow: 0 0 16px rgba(59, 130, 246, 0.5);
        }

        /* Power Level Indicator */
        .power-indicator {
            position: absolute;
            top: 15px;
            left: 15px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(0,0,0,0.8), rgba(255,255,255,0.1));
            border: 2px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-family: 'Orbitron', monospace;
            font-size: 16px;
            z-index: 10;
        }

        @media (max-width: 768px) {
            .slide-container {
                flex-direction: column;
                align-items: center;
                gap: 30px;
            }
            
            .clash-card {
                width: 100%;
                max-width: 320px;
                height: auto;
                min-height: 520px;
            }
            
            .section-title {
                font-size: 1.2rem;
                padding: 20px 25px;
                margin: 30px 0 20px 0;
            }

            .page-header h1 {
                font-size: 2.5rem;
            }
        }

        /* Enhanced Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 20px rgba(124, 58, 237, 0.4); }
            50% { box-shadow: 0 0 40px rgba(124, 58, 237, 0.8); }
        }

        .clash-card {
            animation: fadeInUp 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            opacity: 0;
        }

        .clash-card:nth-child(1) { animation-delay: 0.1s; }
        .clash-card:nth-child(2) { animation-delay: 0.2s; }
        .clash-card:nth-child(3) { animation-delay: 0.3s; }
        .clash-card:nth-child(4) { animation-delay: 0.4s; }
        .clash-card:nth-child(5) { animation-delay: 0.5s; }

        /* Enhanced Icon Animations */
        @keyframes float {
            0%, 100% { 
                transform: translate(-50%, -50%) translateY(0px) rotate(0deg); 
            }
            25% { 
                transform: translate(-50%, -50%) translateY(-8px) rotate(2deg); 
            }
            50% { 
                transform: translate(-50%, -50%) translateY(-15px) rotate(0deg); 
            }
            75% { 
                transform: translate(-50%, -50%) translateY(-8px) rotate(-2deg); 
            }
        }

        @keyframes pulse {
            0%, 100% { 
                transform: translate(-50%, -50%) scale(1);
                filter: drop-shadow(0 8px 16px rgba(0,0,0,0.4)) brightness(1);
            }
            50% { 
                transform: translate(-50%, -50%) scale(1.05);
                filter: drop-shadow(0 12px 24px rgba(0,0,0,0.6)) brightness(1.2);
            }
        }

        @keyframes glow {
            0%, 100% { 
                text-shadow: 
                    0 0 32px currentColor,
                    0 0 48px currentColor,
                    0 0 64px currentColor;
            }
            50% { 
                text-shadow: 
                    0 0 48px currentColor,
                    0 0 64px currentColor,
                    0 0 80px currentColor,
                    0 0 96px currentColor;
            }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translate(-50%, -50%) translateY(0);
            }
            40% {
                transform: translate(-50%, -50%) translateY(-20px);
            }
            60% {
                transform: translate(-50%, -50%) translateY(-10px);
            }
        }

        .clash-card__image i {
            animation: 
                float 4s ease-in-out infinite,
                pulse 2s ease-in-out infinite,
                glow 3s ease-in-out infinite;
            transform-origin: center;
        }

        /* Different animation patterns for different card types */
        .clash-card:nth-child(1) .clash-card__image i {
            animation: 
                float 3s ease-in-out infinite,
                pulse 2.5s ease-in-out infinite,
                glow 2.5s ease-in-out infinite;
        }

        .clash-card:nth-child(2) .clash-card__image i {
            animation: 
                bounce 4s ease-in-out infinite,
                pulse 3s ease-in-out infinite,
                glow 3.5s ease-in-out infinite;
        }

        .clash-card:nth-child(3) .clash-card__image i {
            animation: 
                float 3.5s ease-in-out infinite,
                pulse 2s ease-in-out infinite,
                glow 2s ease-in-out infinite;
        }

        .clash-card:nth-child(4) .clash-card__image i {
            animation: 
                bounce 3s ease-in-out infinite,
                pulse 2.2s ease-in-out infinite,
                glow 2.8s ease-in-out infinite;
        }

        .clash-card:nth-child(5) .clash-card__image i {
            animation: 
                float 4.5s ease-in-out infinite,
                pulse 3.5s ease-in-out infinite,
                glow 4s ease-in-out infinite;
        }

        /* Enhanced hover effects */
        .clash-card:hover .clash-card__image i {
            animation-duration: 0.5s;
            transform: translate(-50%, -50%) scale(1.3) rotate(5deg);
            filter: drop-shadow(0 16px 32px rgba(0,0,0,0.8)) brightness(1.5);
        }

        /* Staggered animation delays for more dynamic feel */
        .clash-card:nth-child(1) .clash-card__image i { animation-delay: 0s, 0s, 0s; }
        .clash-card:nth-child(2) .clash-card__image i { animation-delay: 0.2s, 0.1s, 0.3s; }
        .clash-card:nth-child(3) .clash-card__image i { animation-delay: 0.4s, 0.2s, 0.6s; }
        .clash-card:nth-child(4) .clash-card__image i { animation-delay: 0.6s, 0.3s, 0.9s; }
        .clash-card:nth-child(5) .clash-card__image i { animation-delay: 0.8s, 0.4s, 1.2s; }

        /* Glow Effects */
        .glow-primary {
            box-shadow: 0 0 32px rgba(124, 58, 237, 0.6);
        }

        .glow-secondary {
            box-shadow: 0 0 32px rgba(8, 145, 178, 0.6);
        }

        .glow-warning {
            box-shadow: 0 0 32px rgba(217, 119, 6, 0.6);
        }

        .glow-success {
            box-shadow: 0 0 32px rgba(5, 150, 105, 0.6);
        }

        .glow-info {
            box-shadow: 0 0 32px rgba(37, 99, 235, 0.6);
        }
    </style>
</head>
<body>
    <div class="page-header">
        <h1><i class="fas fa-crown me-3"></i>MTC CARDS ELITE</h1>
        <p>Premium Clash Style Design untuk Maintenance Tracking & Control</p>
    </div>

    <!-- Basic Metric Cards -->
    <div class="section-title">
        <i class="fas fa-chart-line"></i>Basic Metric Cards
    </div>
    <div class="slide-container">
        <div class="wrapper">
            <div class="clash-card technician">
                <div class="rarity-badge rarity-legendary">LEGENDARY</div>
                <div class="power-indicator">95</div>
                <div class="clash-card__image clash-card__image--technician ">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--technician">Level 5</div>
                <div class="clash-card__unit-name">Total Work Order</div>
                <div class="clash-card__unit-description">
                    Total work orders yang tercatat dalam sistem maintenance tracking dengan status lengkap dan detail monitoring real-time.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--technician clearfix">
                    <div class="one-third">
                        <div class="stat">156<sup>WO</sup></div>
                        <div class="stat-value">Total</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">117</div>
                        <div class="stat-value">Completed</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">+12<sup>%</sup></div>
                        <div class="stat-value">Growth</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper">
            <div class="clash-card machine">
                <div class="rarity-badge rarity-epic">EPIC</div>
                <div class="power-indicator">88</div>
                <div class="clash-card__image clash-card__image--machine">
                     <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--machine">Level 4</div>
                <div class="clash-card__unit-name">Total Downtime</div>
                <div class="clash-card__unit-description">
                    Total downtime yang terjadi pada semua equipment dalam satuan menit dengan analisis penyebab dan trend monitoring.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--machine clearfix">
                    <div class="one-third">
                        <div class="stat">649<sup>min</sup></div>
                        <div class="stat-value">Total DT</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">8</div>
                        <div class="stat-value">Cases</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">-8<sup>%</sup></div>
                        <div class="stat-value">vs Last Month</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper">
            <div class="clash-card downtime">
                <div class="rarity-badge rarity-rare">RARE</div>
                <div class="power-indicator">76</div>
                <div class="clash-card__image clash-card__image--downtime">
                  <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--downtime">Level 3</div>
                <div class="clash-card__unit-name">Downtime Cases</div>
                <div class="clash-card__unit-description">
                    Jumlah kasus downtime yang terjadi dengan kategorisasi berdasarkan jenis dan severity level untuk analisis mendalam.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--downtime clearfix">
                    <div class="one-third">
                        <div class="stat">8<sup>cases</sup></div>
                        <div class="stat-value">Total</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">3</div>
                        <div class="stat-value">Critical</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">+25<sup>%</sup></div>
                        <div class="stat-value">vs Last Month</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper">
            <div class="clash-card performance">
                <div class="rarity-badge rarity-legendary">LEGENDARY</div>
                <div class="power-indicator">92</div>
                <div class="clash-card__image clash-card__image--performance">
                  <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--performance">Level 5</div>
                <div class="clash-card__unit-name">OEE</div>
                <div class="clash-card__unit-description">
                    Overall Equipment Effectiveness yang mengukur efisiensi produksi dengan metrik standar industri dan benchmarking.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--performance clearfix">
                    <div class="one-third">
                        <div class="stat">87.5<sup>%</sup></div>
                        <div class="stat-value">Current</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">85<sup>%</sup></div>
                        <div class="stat-value">Target</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">+3<sup>%</sup></div>
                        <div class="stat-value">Improvement</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Icon Cards -->
    <div class="section-title">
        <i class="fas fa-icons"></i>Icon Cards
    </div>
    <div class="slide-container">
        <div class="wrapper">
            <div class="clash-card technician">
                <div class="rarity-badge rarity-epic">EPIC</div>
                <div class="power-indicator">85</div>
                <div class="clash-card__image clash-card__image--technician">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--technician">Level 5</div>
                <div class="clash-card__unit-name">Machine Performance</div>
                <div class="clash-card__unit-description">
                    Performance metrics untuk semua mesin produksi dengan monitoring real-time dan predictive analytics capabilities.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--technician clearfix">
                    <div class="one-third">
                        <div class="stat">94.2<sup>%</sup></div>
                        <div class="stat-value">Efficiency</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">24</div>
                        <div class="stat-value">Hours/Day</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">8</div>
                        <div class="stat-value">Issues</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper">
            <div class="clash-card machine">
                <div class="rarity-badge rarity-rare">RARE</div>
                <div class="power-indicator">78</div>
                <div class="clash-card__image clash-card__image--machine">
                     <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--machine">Level 4</div>
                <div class="clash-card__unit-name">Technician Team</div>
                <div class="clash-card__unit-description">
                    Team maintenance technician dengan skill level dan performance tracking system untuk optimal resource allocation.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--machine clearfix">
                    <div class="one-third">
                        <div class="stat">12</div>
                        <div class="stat-value">Members</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">4.5</div>
                        <div class="stat-value">Avg Rating</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">98<sup>%</sup></div>
                        <div class="stat-value">Availability</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper">
            <div class="clash-card downtime">
                <div class="rarity-badge rarity-epic">EPIC</div>
                <div class="power-indicator">82</div>
                <div class="clash-card__image clash-card__image--downtime">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--downtime">Level 3</div>
                <div class="clash-card__unit-name">Maintenance Rate</div>
                <div class="clash-card__unit-description">
                    Average time yang dibutuhkan untuk menyelesaikan setiap work order maintenance dengan efficiency optimization.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--downtime clearfix">
                    <div class="one-third">
                        <div class="stat">2.3<sup>h</sup></div>
                        <div class="stat-value">Avg Time</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">156</div>
                        <div class="stat-value">Total Jobs</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">-15<sup>%</sup></div>
                        <div class="stat-value">vs Target</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper">
            <div class="clash-card performance">
                <div class="rarity-badge rarity-rare">RARE</div>
                <div class="power-indicator">74</div>
                <div class="clash-card__image clash-card__image--performance">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--performance">Level 5</div>
                <div class="clash-card__unit-name">Failure Rate</div>
                <div class="clash-card__unit-description">
                    Monthly average failure rate untuk semua equipment dengan trend analysis dan improvement tracking system.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--performance clearfix">
                    <div class="one-third">
                        <div class="stat">5.1<sup>%</sup></div>
                        <div class="stat-value">Current</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">6.0<sup>%</sup></div>
                        <div class="stat-value">Target</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">-15<sup>%</sup></div>
                        <div class="stat-value">Improvement</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Cards -->
    <div class="section-title">
        <i class="fas fa-tasks"></i>Progress Cards
    </div>
    <div class="slide-container">
        <div class="wrapper">
            <div class="clash-card technician">
                <div class="rarity-badge rarity-legendary">LEGENDARY</div>
                <div class="power-indicator">90</div>
                <div class="clash-card__image clash-card__image--technician">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--technician">Level 5</div>
                <div class="clash-card__unit-name">Monthly Target</div>
                <div class="clash-card__unit-description">
                    Progress pencapaian monthly target untuk work order completion dengan real-time monitoring dan alert system.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--technician clearfix">
                    <div class="one-third">
                        <div class="stat">75<sup>%</sup></div>
                        <div class="stat-value">Progress</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">117<sup>/156</sup></div>
                        <div class="stat-value">Completed</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">39</div>
                        <div class="stat-value">Remaining</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper">
            <div class="clash-card machine">
                <div class="rarity-badge rarity-epic">EPIC</div>
                <div class="power-indicator">86</div>
                <div class="clash-card__image clash-card__image--machine">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--machine">Level 4</div>
                <div class="clash-card__unit-name">Downtime Reduction</div>
                <div class="clash-card__unit-description">
                    Progress pencapaian target downtime reduction dengan improvement tracking dan optimization strategies.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--machine clearfix">
                    <div class="one-third">
                        <div class="stat">92<sup>%</sup></div>
                        <div class="stat-value">Achievement</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">-56<sup>min</sup></div>
                        <div class="stat-value">From Target</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">8<sup>%</sup></div>
                        <div class="stat-value">Improvement</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper">
            <div class="clash-card downtime">
                <div class="rarity-badge rarity-rare">RARE</div>
                <div class="power-indicator">80</div>
                <div class="clash-card__image clash-card__image--downtime">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--downtime">Level 3</div>
                <div class="clash-card__unit-name">Training Progress</div>
                <div class="clash-card__unit-description">
                    Progress training program untuk technician team dengan skill development tracking dan certification management.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--downtime clearfix">
                    <div class="one-third">
                        <div class="stat">68<sup>%</sup></div>
                        <div class="stat-value">Progress</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">8<sup>/12</sup></div>
                        <div class="stat-value">Staff Trained</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">4</div>
                        <div class="stat-value">Remaining</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid Cards -->
    <div class="section-title">
        <i class="fas fa-th"></i>Stats Grid Cards
    </div>
    <div class="slide-container">
        <div class="wrapper">
            <div class="clash-card technician">
                <div class="rarity-badge rarity-legendary">LEGENDARY</div>
                <div class="power-indicator">94</div>
                <div class="clash-card__image clash-card__image--technician">
                     <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--technician">Level 5</div>
                <div class="clash-card__unit-name">Failure Categories</div>
                <div class="clash-card__unit-description">
                    Distribusi failure categories berdasarkan jenis masalah yang terjadi pada equipment dengan detailed analysis dan reporting.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--technician clearfix">
                    <div class="one-third">
                        <div class="stat">45<sup>%</sup></div>
                        <div class="stat-value">MEKANIKAL</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">35<sup>%</sup></div>
                        <div class="stat-value">ELEKTRIKAL</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">20<sup>%</sup></div>
                        <div class="stat-value">PNEUMATIC</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wrapper">
            <div class="clash-card machine">
                <div class="rarity-badge rarity-epic">EPIC</div>
                <div class="power-indicator">87</div>
                <div class="clash-card__image clash-card__image--machine">
                     <i class="fas fa-tools"></i>
                </div>
                <div class="clash-card__level clash-card__level--machine">Level 4</div>
                <div class="clash-card__unit-name">Technician Performance</div>
                <div class="clash-card__unit-description">
                    Performance metrics untuk technician team dengan rating system dan success rate tracking untuk continuous improvement.
                </div>
                <div class="clash-card__unit-stats clash-card__unit-stats--machine clearfix">
                    <div class="one-third">
                        <div class="stat">4.2</div>
                        <div class="stat-value">Avg Rating</div>
                    </div>
                    <div class="one-third">
                        <div class="stat">92<sup>%</sup></div>
                        <div class="stat-value">Success Rate</div>
                    </div>
                    <div class="one-third no-border">
                        <div class="stat">1.5<sup>h</sup></div>
                        <div class="stat-value">Avg Response</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
