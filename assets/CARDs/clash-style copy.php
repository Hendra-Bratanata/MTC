<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MTC Cards - Modern Clash Style Design</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --border-radius-size: 20px;
            --barbarian: #EC9B3B;
            --archer: #EE5487;
            --giant: #F6901A;
            --goblin: #82BB30;
            --wizard: #4FACFF;
            --technician: #6366f1;
            --machine: #ec4899;
            --downtime: #06b6d4;
            --performance: #10b981;
            --maintenance: #f59e0b;
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        *, *:before, *:after {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            font-family: 'Inter', sans-serif;
            color: #ffffff;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            overflow-x: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .page-header {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
        }

        .page-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 15px;
            background: linear-gradient(45deg, #ffffff, #f0f0f0, #ffffff);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 3s ease-in-out infinite;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.5);
            letter-spacing: -2px;
        }

        @keyframes shimmer {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .page-header p {
            font-size: 1.3rem;
            font-weight: 300;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin: 0;
        }

        .slide-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .wrapper {
            padding: 20px 0;
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .clash-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 320px;
            border-radius: var(--border-radius-size);
            position: relative;
            text-align: center;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.05),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            z-index: 1;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
        }

        .clash-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s;
            z-index: -1;
        }

        .clash-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 
                0 30px 60px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .clash-card:hover::before {
            transform: translateX(100%);
        }

        .clash-card__image {
            position: relative;
            height: 240px;
            margin-bottom: 30px;
            border-top-left-radius: var(--border-radius-size);
            border-top-right-radius: var(--border-radius-size);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background: linear-gradient(135deg, var(--technician) 0%, #764ba2 100%);
        }

        .clash-card__image::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 30%,
                rgba(255, 255, 255, 0.1) 50%,
                transparent 70%
            );
            animation: shimmerImage 3s infinite;
        }

        @keyframes shimmerImage {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .clash-card__image--technician {
            background: linear-gradient(135deg, var(--technician) 0%, #764ba2 100%);
            position: relative;
        }

        .clash-card__image--technician::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.2) 0%, transparent 50%);
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        .clash-card__image--technician img {
            width: 180px;
            height: 180px;
            object-fit: contain;
            position: relative;
            z-index: 2;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.3));
            transition: transform 0.3s ease;
        }

        .clash-card:hover .clash-card__image--technician img {
            transform: scale(1.1) rotate(5deg);
        }

        .clash-card__level {
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 8px;
            letter-spacing: 2px;
            opacity: 0.8;
        }

        .clash-card__level--technician {
            color: var(--technician);
            text-shadow: 0 0 10px rgba(99, 102, 241, 0.3);
        }

        .clash-card__unit-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #1f2937, #374151);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .clash-card__unit-description {
            padding: 0 25px 25px;
            font-size: 14px;
            line-height: 1.6;
            color: #6b7280;
            font-weight: 400;
            margin-bottom: 0;
        }

        .clash-card__unit-stats {
            color: white;
            font-weight: 600;
            border-bottom-left-radius: var(--border-radius-size);
            border-bottom-right-radius: var(--border-radius-size);
            background: var(--technician);
            position: relative;
            overflow: hidden;
        }

        .clash-card__unit-stats::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .clash-card:hover .clash-card__unit-stats::before {
            left: 100%;
        }

        .clash-card__unit-stats--technician {
            background: linear-gradient(135deg, var(--technician) 0%, #764ba2 100%);
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .clash-card__unit-stats .one-third {
            width: 33.333%;
            float: left;
            padding: 20px 10px;
            position: relative;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .clash-card__unit-stats .one-third:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .clash-card__unit-stats .one-third:last-child {
            border-right: none;
        }

        .clash-card__unit-stats sup {
            position: absolute;
            bottom: 4px; 
            font-size: 40%;
            margin-left: 1px;
            font-weight: 300;
        }

        .clash-card__unit-stats .stat {
            position: relative;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .clash-card__unit-stats .stat-value {
            text-transform: uppercase;
            font-weight: 500;
            font-size: 11px;
            letter-spacing: 1px;
            opacity: 0.9;
        }

        .clearfix:after {
            visibility: hidden;
            display: block;
            font-size: 0;
            content: " ";
            clear: both;
            height: 0;
        }

        /* Floating particles background */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.5rem;
            }
            
            .slide-container {
                flex-direction: column;
                align-items: center;
                gap: 30px;
            }
            
            .clash-card {
                width: 100%;
                max-width: 320px;
            }
            
            .clash-card__unit-stats .one-third {
                padding: 15px 5px;
            }
            
            .clash-card__unit-stats .stat {
                font-size: 22px;
            }
        }

        /* Modern card styles for other types */
        .clash-card__image--machine {
            background: linear-gradient(135deg, var(--machine) 0%, #f5576c 100%);
        }

        .clash-card__image--downtime {
            background: linear-gradient(135deg, var(--downtime) 0%, #00f2fe 100%);
        }

        .clash-card__image--performance {
            background: linear-gradient(135deg, var(--performance) 0%, #38f9d7 100%);
        }

        .clash-card__image--maintenance {
            background: linear-gradient(135deg, var(--maintenance) 0%, #fee140 100%);
        }

        .clash-card__level--machine { color: var(--machine); }
        .clash-card__level--downtime { color: var(--downtime); }
        .clash-card__level--performance { color: var(--performance); }
        .clash-card__level--maintenance { color: var(--maintenance); }

        .clash-card__unit-stats--machine { background: linear-gradient(135deg, var(--machine) 0%, #f5576c 100%); }
        .clash-card__unit-stats--downtime { background: linear-gradient(135deg, var(--downtime) 0%, #00f2fe 100%); }
        .clash-card__unit-stats--performance { background: linear-gradient(135deg, var(--performance) 0%, #38f9d7 100%); }
        .clash-card__unit-stats--maintenance { background: linear-gradient(135deg, var(--maintenance) 0%, #fee140 100%); }
    </style>
</head>
<body>
    <!-- Floating Particles Background -->
    <div class="particles" id="particles"></div>

    <div class="page-header">
        <h1><i class="fas fa-tools me-3"></i>MTC CARDS</h1>
        <p>Modern Maintenance Tracking & Control</p>
    </div>

    <div class="slide-container">
      
      <div class="wrapper">
        <div class="clash-card technician">
          <div class="clash-card__image clash-card__image--technician">
            <img src="https://img.icons8.com/color/320/task.png" alt="task">
          </div>
          <div class="clash-card__level clash-card__level--technician">Level 5</div>
          <div class="clash-card__unit-name">Senior Technician</div>
          <div class="clash-card__unit-description">
            Expert maintenance technician with advanced diagnostic skills and quick problem-solving abilities. Specializes in complex machinery repairs and preventive maintenance.
          </div>

          <div class="clash-card__unit-stats clash-card__unit-stats--technician clearfix">
            <div class="one-third">
              <div class="stat">4.8<sup>⭐</sup></div>
              <div class="stat-value">Rating</div>
            </div>

            <div class="one-third">
              <div class="stat">156</div>
              <div class="stat-value">Jobs Done</div>
            </div>

            <div class="one-third no-border">
              <div class="stat">98%</div>
              <div class="stat-value">Success Rate</div>
            </div>

          </div>

        </div> <!-- end clash-card technician-->
      </div> <!-- end wrapper -->
      
      <div class="wrapper">
        <div class="clash-card machine">
          <div class="clash-card__image clash-card__image--machine">
            <img src="https://img.icons8.com/color/240/industry.png" alt="machine" />
          </div>
          <div class="clash-card__level clash-card__level--machine">Level 4</div>
          <div class="clash-card__unit-name">Production Machine</div>
          <div class="clash-card__unit-description">
            High-performance industrial machine with automated controls and real-time monitoring capabilities. Requires regular maintenance to ensure optimal production output.
          </div>

          <div class="clash-card__unit-stats clash-card__unit-stats--machine clearfix">
            <div class="one-third">
              <div class="stat">94<sup>%</sup></div>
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

        </div> <!-- end clash-card machine-->
      </div> <!-- end wrapper -->
      
      <div class="wrapper">
        <div class="clash-card downtime">
          <div class="clash-card__image clash-card__image--downtime">
            <img src="https://img.icons8.com/color/240/time.png" alt="downtime" />
          </div>
          <div class="clash-card__level clash-card__level--downtime">Level 3</div>
          <div class="clash-card__unit-name">Downtime Tracker</div>
          <div class="clash-card__unit-description">
            Comprehensive system for tracking and analyzing equipment downtime. Provides real-time alerts and detailed reports for maintenance planning and optimization.
          </div>

          <div class="clash-card__unit-stats clash-card__unit-stats--downtime clearfix">
            <div class="one-third">
              <div class="stat">649<sup>min</sup></div>
              <div class="stat-value">Total DT</div>
            </div>

            <div class="one-third">
              <div class="stat">8</div>
              <div class="stat-value">Cases</div>
            </div>

            <div class="one-third no-border">
              <div class="stat">-15<sup>%</sup></div>
              <div class="stat-value">vs Last Month</div>
            </div>

          </div>

        </div> <!-- end clash-card downtime-->
      </div> <!-- end wrapper -->
      
       <div class="wrapper">
        <div class="clash-card performance">
          <div class="clash-card__image clash-card__image--performance">
            <img src="https://img.icons8.com/color/240/chart.png" alt="performance" />
          </div>
          <div class="clash-card__level clash-card__level--performance">Level 5</div>
          <div class="clash-card__unit-name">Performance Monitor</div>
          <div class="clash-card__unit-description">
            Advanced analytics system for monitoring equipment performance and OEE metrics. Real-time dashboards and predictive maintenance insights for optimal operations.
          </div>

          <div class="clash-card__unit-stats clash-card__unit-stats--performance clearfix">
            <div class="one-third">
              <div class="stat">87.5<sup>%</sup></div>
              <div class="stat-value">OEE</div>
            </div>

            <div class="one-third">
              <div class="stat">92<sup>%</sup></div>
              <div class="stat-value">Target</div>
            </div>

            <div class="one-third no-border">
              <div class="stat">+3<sup>%</sup></div>
              <div class="stat-value">Improvement</div>
            </div>

          </div>

        </div> <!-- end clash-card performance-->
      </div> <!-- end wrapper -->
      
      <div class="wrapper">
        <div class="clash-card maintenance">
          <div class="clash-card__image clash-card__image--maintenance">
            <img src="https://img.icons8.com/color/240/maintenance.png" alt="maintenance" />
          </div>
          <div class="clash-card__level clash-card__level--maintenance">Level 6</div>
          <div class="clash-card__unit-name">Maintenance Scheduler</div>
          <div class="clash-card__unit-description">
            Intelligent maintenance planning system with automated scheduling and resource optimization. Ensures minimal disruption to production while maximizing equipment lifespan.
          </div>

          <div class="clash-card__unit-stats clash-card__unit-stats--maintenance clearfix">
            <div class="one-third">
              <div class="stat">117<sup>/156</sup></div>
              <div class="stat-value">WO Completed</div>
            </div>

            <div class="one-third">
              <div class="stat">75<sup>%</sup></div>
              <div class="stat-value">Progress</div>
            </div>

            <div class="one-third no-border">
              <div class="stat">2.3<sup>h</sup></div>
              <div class="stat-value">Avg Time</div>
            </div>

          </div>

        </div> <!-- end clash-card maintenance-->
      </div> <!-- end wrapper -->
      
    </div> <!-- end container -->

    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 50;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                // Random size
                const size = Math.random() * 4 + 1;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                
                // Random position
                particle.style.left = Math.random() * 100 + '%';
                
                // Random animation delay
                particle.style.animationDelay = Math.random() * 20 + 's';
                particle.style.animationDuration = (Math.random() * 20 + 20) + 's';
                
                particlesContainer.appendChild(particle);
            }
        }

        // Initialize particles when page loads
        document.addEventListener('DOMContentLoaded', createParticles);

        // Add interactive hover effects
        document.querySelectorAll('.clash-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02) rotateY(5deg)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1) rotateY(0deg)';
            });
        });
    </script>
</body>
</html>
