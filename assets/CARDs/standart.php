<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MTC Cards View - Soft Modern Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            /* Soft Modern Color Palette */
            --primary-soft: #6366f1;
            --primary-light: #818cf8;
            --primary-pale: #e0e7ff;
            
            --secondary-soft: #14b8a6;
            --secondary-light: #2dd4bf;
            --secondary-pale: #ccfbf1;
            
            --accent-soft: #f59e0b;
            --accent-light: #fbbf24;
            --accent-pale: #fef3c7;
            
            --success-soft: #10b981;
            --success-light: #34d399;
            --success-pale: #d1fae5;
            
            --warning-soft: #f97316;
            --warning-light: #fb923c;
            --warning-pale: #fed7aa;
            
            --danger-soft: #ef4444;
            --danger-light: #f87171;
            --danger-pale: #fee2e2;
            
            --info-soft: #3b82f6;
            --info-light: #60a5fa;
            --info-pale: #dbeafe;
            
            --neutral-50: #f9fafb;
            --neutral-100: #f3f4f6;
            --neutral-200: #e5e7eb;
            --neutral-300: #d1d5db;
            --neutral-400: #9ca3af;
            --neutral-500: #6b7280;
            --neutral-600: #4b5563;
            --neutral-700: #374151;
            --neutral-800: #1f2937;
            --neutral-900: #111827;
            
            --shadow-soft: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-medium: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-large: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        body {
            background: linear-gradient(135deg, var(--neutral-50) 0%, var(--primary-pale) 50%, var(--neutral-50) 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            padding: 20px;
            color: var(--neutral-800);
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: var(--shadow-medium);
            text-align: center;
            border: 1px solid var(--neutral-200);
        }

        .page-header h1 {
            color: var(--neutral-800);
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, var(--primary-soft), var(--secondary-soft));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-header p {
            color: var(--neutral-600);
            font-size: 1.1rem;
            font-weight: 400;
        }

        .section-title {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px 30px;
            margin: 40px 0 25px 0;
            color: var(--neutral-700);
            font-weight: 600;
            font-size: 1.2rem;
            box-shadow: var(--shadow-soft);
            border: 1px solid var(--neutral-200);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Modern Card Styles */
        .modern-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: var(--shadow-soft);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            margin-bottom: 30px;
            border: 1px solid var(--neutral-200);
            position: relative;
        }

        .modern-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-soft), var(--secondary-soft));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modern-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-large);
            border-color: var(--neutral-300);
        }

        .modern-card:hover::before {
            opacity: 1;
        }

        .card-header-modern {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(248, 250, 252, 0.9));
            color: var(--neutral-800);
            padding: 25px;
            border: none;
            border-bottom: 1px solid var(--neutral-200);
        }

        .card-header-modern h5 {
            font-weight: 600;
            font-size: 1.1rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-body-modern {
            padding: 30px;
        }

        .metric-value-modern {
            font-size: 2.8rem;
            font-weight: 700;
            margin: 15px 0;
            background: linear-gradient(135deg, var(--primary-soft), var(--secondary-soft));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .metric-label-modern {
            color: var(--neutral-500);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 500;
        }

        .metric-change-modern {
            font-size: 0.85rem;
            margin-top: 10px;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        .metric-change-modern.positive {
            background: var(--success-pale);
            color: var(--success-soft);
        }

        .metric-change-modern.negative {
            background: var(--danger-pale);
            color: var(--danger-soft);
        }

        /* Icon Cards Modern */
        .icon-card-modern {
            text-align: center;
        }

        .icon-card-modern .card-icon-modern {
            font-size: 3.5rem;
            margin: 25px 0;
            width: 100px;
            height: 100px;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 25px auto;
            background: linear-gradient(135deg, var(--primary-pale), var(--secondary-pale));
            color: var(--primary-soft);
            box-shadow: var(--shadow-soft);
            transition: all 0.3s ease;
        }

        .modern-card:hover .icon-card-modern .card-icon-modern {
            transform: scale(1.1) rotate(5deg);
            box-shadow: var(--shadow-medium);
        }

        .icon-card-modern.primary .card-icon-modern {
            background: linear-gradient(135deg, var(--primary-pale), var(--primary-light));
            color: var(--primary-soft);
        }

        .icon-card-modern.success .card-icon-modern {
            background: linear-gradient(135deg, var(--success-pale), var(--success-light));
            color: var(--success-soft);
        }

        .icon-card-modern.warning .card-icon-modern {
            background: linear-gradient(135deg, var(--warning-pale), var(--warning-light));
            color: var(--warning-soft);
        }

        .icon-card-modern.danger .card-icon-modern {
            background: linear-gradient(135deg, var(--danger-pale), var(--danger-light));
            color: var(--danger-soft);
        }

        /* Progress Cards Modern */
        .progress-card-modern .progress {
            height: 12px;
            border-radius: 10px;
            margin: 20px 0;
            background: var(--neutral-200);
            overflow: hidden;
        }

        .progress-card-modern .progress-bar {
            border-radius: 10px;
            background: linear-gradient(90deg, var(--primary-soft), var(--secondary-soft));
            transition: width 1s ease;
        }

        .progress-label-modern {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            color: var(--neutral-600);
            margin-bottom: 10px;
            font-weight: 500;
        }

        /* Stats Grid Modern */
        .stats-grid-modern {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 25px 0;
        }

        .stat-item-modern {
            text-align: center;
            padding: 20px;
            background: var(--neutral-50);
            border-radius: 15px;
            border: 1px solid var(--neutral-200);
            transition: all 0.3s ease;
        }

        .stat-item-modern:hover {
            background: var(--neutral-100);
            transform: translateY(-2px);
            box-shadow: var(--shadow-soft);
        }

        .stat-value-modern {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-soft), var(--secondary-soft));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label-modern {
            font-size: 0.85rem;
            color: var(--neutral-500);
            margin-top: 8px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Activity Cards Modern */
        .activity-item-modern {
            display: flex;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid var(--neutral-200);
            transition: all 0.3s ease;
        }

        .activity-item-modern:last-child {
            border-bottom: none;
        }

        .activity-item-modern:hover {
            background: var(--neutral-50);
            margin: 0 -20px;
            padding: 20px;
            border-radius: 10px;
        }

        .activity-icon-modern {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 1.2rem;
            background: var(--primary-pale);
            color: var(--primary-soft);
            box-shadow: var(--shadow-soft);
        }

        .activity-content-modern {
            flex: 1;
        }

        .activity-title-modern {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--neutral-800);
        }

        .activity-time-modern {
            font-size: 0.85rem;
            color: var(--neutral-500);
        }

        /* Team Cards Modern */
        .team-member-modern {
            display: flex;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid var(--neutral-200);
            transition: all 0.3s ease;
        }

        .team-member-modern:last-child {
            border-bottom: none;
        }

        .team-member-modern:hover {
            background: var(--neutral-50);
            margin: 0 -20px;
            padding: 20px;
            border-radius: 10px;
        }

        .member-avatar-modern {
            width: 60px;
            height: 60px;
            border-radius: 20px;
            margin-right: 20px;
            object-fit: cover;
            box-shadow: var(--shadow-soft);
            border: 3px solid var(--neutral-200);
        }

        .member-info-modern {
            flex: 1;
        }

        .member-name-modern {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--neutral-800);
            font-size: 1.1rem;
        }

        .member-role-modern {
            font-size: 0.9rem;
            color: var(--neutral-500);
        }

        .member-performance-modern {
            text-align: right;
        }

        .performance-score-modern {
            font-size: 1.4rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--success-soft), var(--secondary-soft));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Alert Cards Modern */
        .alert-card-modern {
            border-left: 4px solid;
            background: rgba(255, 255, 255, 0.8);
        }

        .alert-card-modern.info {
            border-left-color: var(--info-soft);
        }

        .alert-card-modern.warning {
            border-left-color: var(--warning-soft);
        }

        .alert-card-modern.success {
            border-left-color: var(--success-soft);
        }

        .alert-card-modern.danger {
            border-left-color: var(--danger-soft);
        }

        /* Chart Cards Modern */
        .chart-card-modern {
            position: relative;
        }

        .mini-chart-modern {
            height: 120px;
            margin: 20px 0;
            background: var(--neutral-50);
            border-radius: 15px;
            padding: 20px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
        }

        .chart-bar {
            width: 20px;
            background: linear-gradient(to top, var(--primary-soft), var(--primary-light));
            border-radius: 10px 10px 0 0;
            transition: all 0.3s ease;
        }

        .chart-bar:hover {
            transform: scaleY(1.1);
            box-shadow: var(--shadow-soft);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stats-grid-modern {
                grid-template-columns: 1fr;
            }
            
            .metric-value-modern {
                font-size: 2.2rem;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .section-title {
                font-size: 1rem;
                padding: 15px 20px;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modern-card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .modern-card:nth-child(1) { animation-delay: 0.1s; }
        .modern-card:nth-child(2) { animation-delay: 0.2s; }
        .modern-card:nth-child(3) { animation-delay: 0.3s; }
        .modern-card:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-th-large me-3"></i>MTC Cards View</h1>
            <p>Soft Modern Design Collection untuk Maintenance Tracking & Control</p>
        </div>

        <!-- Basic Metric Cards -->
        <div class="section-title">
            <i class="fas fa-chart-line"></i>Basic Metric Cards
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-tools"></i>Total Work Order</h5>
                    </div>
                    <div class="card-body card-body-modern text-center">
                        <div class="metric-value-modern">156</div>
                        <div class="metric-label-modern">Work Orders</div>
                        <div class="metric-change-modern positive">
                            <i class="fas fa-arrow-up"></i>12% dari bulan lalu
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-clock"></i>Total Downtime</h5>
                    </div>
                    <div class="card-body card-body-modern text-center">
                        <div class="metric-value-modern">649</div>
                        <div class="metric-label-modern">Menit</div>
                        <div class="metric-change-modern negative">
                            <i class="fas fa-arrow-down"></i>8% dari bulan lalu
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-exclamation-triangle"></i>Downtime Cases</h5>
                    </div>
                    <div class="card-body card-body-modern text-center">
                        <div class="metric-value-modern">8</div>
                        <div class="metric-label-modern">Cases</div>
                        <div class="metric-change-modern positive">
                            <i class="fas fa-arrow-up"></i>25% dari bulan lalu
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-tachometer-alt"></i>OEE</h5>
                    </div>
                    <div class="card-body card-body-modern text-center">
                        <div class="metric-value-modern">87.5</div>
                        <div class="metric-label-modern">%</div>
                        <div class="metric-change-modern positive">
                            <i class="fas fa-arrow-up"></i>3% dari bulan lalu
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Icon Cards -->
        <div class="section-title">
            <i class="fas fa-icons"></i>Icon Cards
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card icon-card-modern primary">
                    <div class="card-body card-body-modern">
                        <div class="card-icon-modern">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h5>Machine Performance</h5>
                        <div class="metric-value-modern">94.2</div>
                        <div class="metric-label-modern">Efficiency %</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card icon-card-modern success">
                    <div class="card-body card-body-modern">
                        <div class="card-icon-modern">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5>Technician Team</h5>
                        <div class="metric-value-modern">12</div>
                        <div class="metric-label-modern">Active Members</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card icon-card-modern warning">
                    <div class="card-body card-body-modern">
                        <div class="card-icon-modern">
                            <i class="fas fa-wrench"></i>
                        </div>
                        <h5>Maintenance Rate</h5>
                        <div class="metric-value-modern">2.3</div>
                        <div class="metric-label-modern">Hours per Job</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card icon-card-modern danger">
                    <div class="card-body card-body-modern">
                        <div class="card-icon-modern">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h5>Failure Rate</h5>
                        <div class="metric-value-modern">5.1</div>
                        <div class="metric-label-modern">Monthly Average %</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Cards -->
        <div class="section-title">
            <i class="fas fa-tasks"></i>Progress Cards
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="card modern-card progress-card-modern">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-tasks"></i>Monthly Target</h5>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="progress-label-modern">
                            <span>Work Orders Completed</span>
                            <span>75%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: 75%"></div>
                        </div>
                        <div class="text-center mt-4">
                            <div class="metric-value-modern">117 / 156</div>
                            <div class="metric-label-modern">WO Completed</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card modern-card progress-card-modern">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-clock"></i>Downtime Reduction</h5>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="progress-label-modern">
                            <span>Target Achievement</span>
                            <span>92%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: 92%"></div>
                        </div>
                        <div class="text-center mt-4">
                            <div class="metric-value-modern">-56</div>
                            <div class="metric-label-modern">Minutes From Target</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card modern-card progress-card-modern">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-graduation-cap"></i>Training Progress</h5>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="progress-label-modern">
                            <span>Technician Training</span>
                            <span>68%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-warning" style="width: 68%"></div>
                        </div>
                        <div class="text-center mt-4">
                            <div class="metric-value-modern">8 / 12</div>
                            <div class="metric-label-modern">Staff Trained</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid Cards -->
        <div class="section-title">
            <i class="fas fa-th"></i>Stats Grid Cards
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="card modern-card">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-chart-pie"></i>Failure Categories</h5>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="stats-grid-modern">
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">45%</div>
                                <div class="stat-label-modern">MEKANIKAL</div>
                            </div>
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">35%</div>
                                <div class="stat-label-modern">ELEKTRIKAL</div>
                            </div>
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">20%</div>
                                <div class="stat-label-modern">PNEUMATIC</div>
                            </div>
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">8</div>
                                <div class="stat-label-modern">Total Cases</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card modern-card">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-users-cog"></i>Technician Performance</h5>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="stats-grid-modern">
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">4.2</div>
                                <div class="stat-label-modern">Avg Rating</div>
                            </div>
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">92%</div>
                                <div class="stat-label-modern">Success Rate</div>
                            </div>
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">1.5</div>
                                <div class="stat-label-modern">Avg Response (h)</div>
                            </div>
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">12</div>
                                <div class="stat-label-modern">Team Size</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Cards -->
        <div class="section-title">
            <i class="fas fa-history"></i>Activity Cards
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="card modern-card">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-list-alt"></i>Recent Activities</h5>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="activity-item-modern">
                            <div class="activity-icon-modern">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div class="activity-content-modern">
                                <div class="activity-title-modern">New Work Order Created</div>
                                <div class="activity-time-modern">Mesin Produksi 1 - 2 jam yang lalu</div>
                            </div>
                        </div>
                        <div class="activity-item-modern">
                            <div class="activity-icon-modern">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="activity-content-modern">
                                <div class="activity-title-modern">Maintenance Completed</div>
                                <div class="activity-time-modern">Conveyor Belt - 4 jam yang lalu</div>
                            </div>
                        </div>
                        <div class="activity-item-modern">
                            <div class="activity-icon-modern">
                                <i class="fas fa-exclamation"></i>
                            </div>
                            <div class="activity-content-modern">
                                <div class="activity-title-modern">Critical Alert</div>
                                <div class="activity-time-modern">Motor Overload - 6 jam yang lalu</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card modern-card">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-bell"></i>System Notifications</h5>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="activity-item-modern">
                            <div class="activity-icon-modern">
                                <i class="fas fa-info"></i>
                            </div>
                            <div class="activity-content-modern">
                                <div class="activity-title-modern">Schedule Update</div>
                                <div class="activity-time-modern">Monthly maintenance scheduled</div>
                            </div>
                        </div>
                        <div class="activity-item-modern">
                            <div class="activity-icon-modern">
                                <i class="fas fa-download"></i>
                            </div>
                            <div class="activity-content-modern">
                                <div class="activity-title-modern">Report Generated</div>
                                <div class="activity-time-modern">August performance report ready</div>
                            </div>
                        </div>
                        <div class="activity-item-modern">
                            <div class="activity-icon-modern">
                                <i class="fas fa-tools"></i>
                            </div>
                            <div class="activity-content-modern">
                                <div class="activity-title-modern">Parts Request</div>
                                <div class="activity-time-modern">Bearing replacement needed</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Performance Cards -->
        <div class="section-title">
            <i class="fas fa-users"></i>Team Performance Cards
        </div>
        <div class="row">
            <div class="col-lg-8">
                <div class="card modern-card">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-user-tie"></i>Technician Performance Leaderboard</h5>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="team-member-modern">
                            <img src="https://picsum.photos/seed/tech1/60/60.jpg" alt="Ahmad" class="member-avatar-modern">
                            <div class="member-info-modern">
                                <div class="member-name-modern">Ahmad</div>
                                <div class="member-role-modern">Senior Technician</div>
                            </div>
                            <div class="member-performance-modern">
                                <div class="performance-score-modern">4.8</div>
                                <div class="text-muted">⭐⭐⭐⭐⭐</div>
                            </div>
                        </div>
                        <div class="team-member-modern">
                            <img src="https://picsum.photos/seed/tech2/60/60.jpg" alt="Budi" class="member-avatar-modern">
                            <div class="member-info-modern">
                                <div class="member-name-modern">Budi</div>
                                <div class="member-role-modern">Electrical Specialist</div>
                            </div>
                            <div class="member-performance-modern">
                                <div class="performance-score-modern">4.6</div>
                                <div class="text-muted">⭐⭐⭐⭐⭐</div>
                            </div>
                        </div>
                        <div class="team-member-modern">
                            <img src="https://picsum.photos/seed/tech3/60/60.jpg" alt="Siti" class="member-avatar-modern">
                            <div class="member-info-modern">
                                <div class="member-name-modern">Siti</div>
                                <div class="member-role-modern">Mechanical Expert</div>
                            </div>
                            <div class="member-performance-modern">
                                <div class="performance-score-modern">4.5</div>
                                <div class="text-muted">⭐⭐⭐⭐⭐</div>
                            </div>
                        </div>
                        <div class="team-member-modern">
                            <img src="https://picsum.photos/seed/tech4/60/60.jpg" alt="Rudi" class="member-avatar-modern">
                            <div class="member-info-modern">
                                <div class="member-name-modern">Rudi</div>
                                <div class="member-role-modern">Junior Technician</div>
                            </div>
                            <div class="member-performance-modern">
                                <div class="performance-score-modern">4.2</div>
                                <div class="text-muted">⭐⭐⭐⭐</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card modern-card">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-trophy"></i>Team Statistics</h5>
                    </div>
                    <div class="card-body card-body-modern text-center">
                        <div class="stats-grid-modern">
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">4.5</div>
                                <div class="stat-label-modern">Avg Rating</div>
                            </div>
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">156</div>
                                <div class="stat-label-modern">Jobs Done</div>
                            </div>
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">98%</div>
                                <div class="stat-label-modern">Success Rate</div>
                            </div>
                            <div class="stat-item-modern">
                                <div class="stat-value-modern">1.2</div>
                                <div class="stat-label-modern">Avg Time (h)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Cards -->
        <div class="section-title">
            <i class="fas fa-exclamation-circle"></i>Alert & Status Cards
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card alert-card-modern info">
                    <div class="card-body card-body-modern">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-info-circle fa-2x" style="color: var(--info-soft);"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">System Update</h6>
                                <p class="mb-0 small" style="color: var(--neutral-600);">New version available</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card alert-card-modern warning">
                    <div class="card-body card-body-modern">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-exclamation-triangle fa-2x" style="color: var(--warning-soft);"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Maintenance Due</h6>
                                <p class="mb-0 small" style="color: var(--neutral-600);">3 machines need service</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card alert-card-modern success">
                    <div class="card-body card-body-modern">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-check-circle fa-2x" style="color: var(--success-soft);"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Target Achieved</h6>
                                <p class="mb-0 small" style="color: var(--neutral-600);">Monthly goal completed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card modern-card alert-card-modern danger">
                    <div class="card-body card-body-modern">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <i class="fas fa-times-circle fa-2x" style="color: var(--danger-soft);"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Critical Issue</h6>
                                <p class="mb-0 small" style="color: var(--neutral-600);">Motor failure detected</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Cards -->
        <div class="section-title">
            <i class="fas fa-chart-area"></i>Chart Cards
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="card modern-card chart-card-modern">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-chart-line"></i>Downtime Trend</h5>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="mini-chart-modern">
                            <div class="chart-bar" style="height: 60%;"></div>
                            <div class="chart-bar" style="height: 80%;"></div>
                            <div class="chart-bar" style="height: 45%;"></div>
                            <div class="chart-bar" style="height: 70%;"></div>
                            <div class="chart-bar" style="height: 55%;"></div>
                            <div class="chart-bar" style="height: 40%; background: linear-gradient(to top, var(--success-soft), var(--success-light));"></div>
                            <div class="chart-bar" style="height: 30%; background: linear-gradient(to top, var(--success-soft), var(--success-light));"></div>
                        </div>
                        <div class="text-center mt-4">
                            <div class="metric-value-modern">-15%</div>
                            <div class="metric-label-modern">vs Last Month</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card modern-card chart-card-modern">
                    <div class="card-header card-header-modern">
                        <h5><i class="fas fa-chart-pie"></i>OEE Performance</h5>
                    </div>
                    <div class="card-body card-body-modern">
                        <div class="mini-chart-modern d-flex align-items-center justify-content-center" style="position: relative; background: transparent;">
                            <div style="width: 120px; height: 120px; border-radius: 50%; background: conic-gradient(var(--success-soft) 0% 87.5%, var(--neutral-200) 87.5% 100%); box-shadow: var(--shadow-soft);"></div>
                            <div style="position: absolute; width: 80px; height: 80px; border-radius: 50%; background: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.4em; background: linear-gradient(135deg, var(--success-soft), var(--secondary-soft)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">87.5%</div>
                        </div>
                        <div class="text-center mt-4">
                            <div class="metric-value-modern">87.5</div>
                            <div class="metric-label-modern">Current OEE %</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
