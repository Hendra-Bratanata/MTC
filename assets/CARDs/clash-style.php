<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MTC Cards - Clash Style Design</title>
    <link href="https://fonts.googleapis.com/css?family=Lato:400,700,900" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --border-radius-size: 14px;
            --barbarian: #EC9B3B;
            --archer: #EE5487;
            --giant: #F6901A;
            --goblin: #82BB30;
            --wizard: #4FACFF;
        }

        *, *:before, *:after {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(to bottom, rgba(140,122,122,1) 0%, rgba(175,135,124,1) 65%, rgba(175,135,124,1) 100%) fixed;
            background: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/195612/coc-background.jpg') no-repeat center center fixed;
            background-size: cover;
            font: 14px/20px "Lato", Arial, sans-serif;
            color: #9E9E9E;
            margin-top: 30px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 50px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }

        .page-header h1 {
            font-size: 3em;
            font-weight: 900;
            margin-bottom: 10px;
            background: linear-gradient(45deg, #FFD700, #FFA500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-header p {
            font-size: 1.2em;
            font-weight: 400;
        }

        .slide-container {
            margin: auto;
          width: 600px;
          text-align: center;
        }

        .wrapper {
          padding-top: 40px;
          padding-bottom: 40px;
          
          &:focus {
            outline: 0;
          }
        }

        .clash-card {
          background: white;
          width: 300px;
          display: inline-block;
          margin: auto;
          border-radius: var(--border-radius-size) + 5;
          position: relative;
          text-align: center;
          box-shadow: -1px 15px 30px -12px black;
          z-index: 9999;
        }

        .clash-card__image {
          position: relative;
          height: 230px;
          margin-bottom: 35px;
          border-top-left-radius: var(--border-radius-size);
          border-top-right-radius: var(--border-radius-size);
        }

        .clash-card__image--barbarian {
          background: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/195612/barbarian-bg.jpg');
          img {
            width: 400px;
            position: absolute;    
            top: -65px;
            left: -70px;
          }
        }

        .clash-card__image--archer {
          background: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/195612/archer-bg.jpg');
          img {
            width: 400px;
            position: absolute;    
            top: -34px;
            left: -37px;
          }
        }

        .clash-card__image--giant {
          background: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/195612/giant-bg.jpg');
          img {
            width: 340px;
            position: absolute;    
            top: -30px;
            left: -25px;
          }
        }

        .clash-card__image--goblin {
          background: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/195612/goblin-bg.jpg');
          img {
            width: 370px;
            position: absolute;    
            top: -21px;
            left: -37px;
          }
        }

        .clash-card__image--wizard {
          background: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/195612/wizard-bg.jpg');
          img {
            width: 345px;
            position: absolute;    
            top: -28px;
            left: -10px;
          }
        }

        /* MTC Custom Images */
        .clash-card__image--technician {
          background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
          img {
            width: 350px;
            position: absolute;    
            top: -40px;
            left: -25px;
          }
        }

        .clash-card__image--machine {
          background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
          img {
            width: 380px;
            position: absolute;    
            top: -35px;
            left: -40px;
          }
        }

        .clash-card__image--downtime {
          background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
          img {
            width: 360px;
            position: absolute;    
            top: -30px;
            left: -30px;
          }
        }

        .clash-card__image--performance {
          background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
          img {
            width: 370px;
            position: absolute;    
            top: -25px;
            left: -35px;
          }
        }

        .clash-card__image--maintenance {
          background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
          img {
            width: 340px;
            position: absolute;    
            top: -20px;
            left: -20px;
          }
        }

        .clash-card__level {
          text-transform: uppercase;
          font-size: 12px;
          font-weight: 700;
          margin-bottom: 3px;
        }

        .clash-card__level--barbarian {
          color: var(--barbarian);
        }

        .clash-card__level--archer {
          color: var(--archer);
        }

        .clash-card__level--giant {
          color: var(--giant);
        }

        .clash-card__level--goblin {
          color: var(--goblin);
        }

        .clash-card__level--wizard {
          color: var(--wizard);
        }

        /* MTC Custom Levels */
        .clash-card__level--technician {
          color: #667eea;
        }

        .clash-card__level--machine {
          color: #f093fb;
        }

        .clash-card__level--downtime {
          color: #4facfe;
        }

        .clash-card__level--performance {
          color: #43e97b;
        }

        .clash-card__level--maintenance {
          color: #fa709a;
        }

        .clash-card__unit-name {
          font-size: 26px;
          color: black;
          font-weight: 900;
          margin-bottom: 5px;
        }

        .clash-card__unit-description {
          padding: 20px;
          margin-bottom: 10px;  
        }

        .clash-card__unit-stats--barbarian {
          background: var(--barbarian);
          
          .one-third {
             border-right: 1px solid #BD7C2F;
          }
        }

        .clash-card__unit-stats--archer {
          background: var(--archer);
          
          .one-third {
             border-right: 1px solid #D04976;
          }
        }

        .clash-card__unit-stats--giant {
          background: var(--giant);
          
          .one-third {
             border-right: 1px solid darken(var(--giant), 8%);
          }
        }

        .clash-card__unit-stats--goblin {
          background: var(--goblin);
          
          .one-third {
             border-right: 1px solid darken(var(--goblin), 6%);
          }
        }

        .clash-card__unit-stats--wizard {
          background: var(--wizard);
          
          .one-third {
             border-right: 1px solid darken(var(--wizard), 6%);
          }
        }

        /* MTC Custom Stats */
        .clash-card__unit-stats--technician {
          background: #667eea;
          
          .one-third {
             border-right: 1px solid darken(#667eea, 15%);
          }
        }

        .clash-card__unit-stats--machine {
          background: #f093fb;
          
          .one-third {
             border-right: 1px solid darken(#f093fb, 15%);
          }
        }

        .clash-card__unit-stats--downtime {
          background: #4facfe;
          
          .one-third {
             border-right: 1px solid darken(#4facfe, 15%);
          }
        }

        .clash-card__unit-stats--performance {
          background: #43e97b;
          
          .one-third {
             border-right: 1px solid darken(#43e97b, 15%);
          }
        }

        .clash-card__unit-stats--maintenance {
          background: #fa709a;
          
          .one-third {
             border-right: 1px solid darken(#fa709a, 15%);
          }
        }

        .clash-card__unit-stats {
          
          color: white;
          font-weight: 700;
          border-bottom-left-radius: var(--border-radius-size);
          border-bottom-right-radius: var(--border-radius-size);
          
          .one-third {
            width: 33%;
            float: left;
            padding: 20px 15px;
          }
          
          sup {
            position: absolute;
            bottom: 4px; 
            font-size: 45%;
            margin-left: 2px;
          }
          
          .stat {
            position: relative;
            font-size: 24px;
            margin-bottom: 10px;
          }
          
          .stat-value {
            text-transform: uppercase;
            font-weight: 400;
            font-size: 12px;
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

        .slide-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        @media (max-width: 768px) {
            .slide-container {
                flex-direction: column;
                align-items: center;
            }
            
            .clash-card {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <h1><i class="fas fa-tools me-3"></i>MTC CARDS</h1>
        <p>Clash Style Design untuk Maintenance Tracking & Control</p>
    </div>

    <div class="slide-container">
      
      <div class="wrapper">
        <div class="clash-card technician">
          <div class="clash-card__image clash-card__image--technician">
            <img src="https://img.icons8.com/color/240/technician.png" alt="technician" />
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
</body>
</html>
