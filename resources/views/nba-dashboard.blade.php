<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRO QUANT | Live Engine</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Fonts: Oswald (Sports Headers) & Inter (Clean Data) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- MathJax for Formulas (CLEANED - NO POLYFILL) -->
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    
    <style>
        :root {
            --bg-deep: #050505;
            --panel-bg: rgba(15, 18, 25, 0.7);
            --neon-blue: #00d4ff;
            --neon-blue-glow: rgba(0, 212, 255, 0.3);
            --neon-green: #00ff88;
            --neon-red: #ff3366;
            --border-subtle: rgba(255, 255, 255, 0.08);
            --text-main: #ffffff;
            --text-muted: #8892b0;
        }

        body { 
            background-color: var(--bg-deep); 
            color: var(--text-main); 
            font-family: 'Inter', sans-serif;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 30px 30px;
            background-position: center center;
        }

        h1, h2, h3, h4, h5, h6, .brand-text, .table-custom-header th {
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .glass-panel { 
            background: var(--panel-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .glass-panel:hover {
            border-color: var(--neon-blue-glow);
            box-shadow: 0 8px 32px 0 rgba(0, 212, 255, 0.1);
        }

        .compact-card { padding: 1rem !important; }
        .compact-card h6 { font-size: 0.9rem; margin-bottom: 0.5rem !important; }
        .compact-card .small { font-size: 0.75rem; }

        .btn-scan {
            background: transparent;
            color: var(--neon-blue);
            border: 1px solid var(--neon-blue);
            font-family: 'Oswald', sans-serif;
            letter-spacing: 2px;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 0 10px var(--neon-blue-glow);
        }
        .btn-scan:hover {
            background: var(--neon-blue);
            color: #000;
            box-shadow: 0 0 20px var(--neon-blue);
        }

        .form-control, .form-select {
            background-color: rgba(0, 0, 0, 0.5) !important;
            border: 1px solid var(--border-subtle) !important;
            color: var(--text-main) !important;
            border-radius: 4px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            transition: all 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--neon-blue) !important;
            box-shadow: 0 0 0 2px var(--neon-blue-glow) !important;
        }
        ::placeholder { color: #555 !important; }
        .input-label { color: var(--text-muted); font-size: 0.7rem; font-weight: 700; letter-spacing: 1.5px; }

        .table { --bs-table-bg: transparent; color: var(--text-main); margin-bottom: 0; }
        .table-custom-header th {
            background: rgba(0,0,0,0.4) !important;
            color: var(--text-muted) !important;
            border-bottom: 1px solid var(--neon-blue) !important;
            padding: 1rem;
        }
        .table td { border-bottom: 1px solid var(--border-subtle); vertical-align: middle; padding: 1rem; }
        
        .accordion-item { background: transparent; border: none; border-bottom: 1px solid var(--border-subtle); }
        .accordion-button { 
            background: transparent !important; 
            color: var(--text-main) !important; 
            font-family: 'Oswald', sans-serif;
            font-size: 1.25rem;
            box-shadow: none !important;
            padding: 1.5rem 1rem;
        }
        .accordion-button:not(.collapsed) { color: var(--neon-blue) !important; }
        .accordion-button::after { filter: invert(1); opacity: 0.5; }
        .accordion-button:not(.collapsed)::after { opacity: 1; }

        .text-cyan { color: var(--neon-blue) !important; }
        
        .portrait-frame {
            border-radius: 12px;
            border: 1px solid var(--neon-blue);
            box-shadow: 0 0 15px var(--neon-blue-glow);
            overflow: hidden;
            position: relative;
            background: #000;
        }
        
        .scanline {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 4px;
            background: var(--neon-blue); opacity: 0.6;
            box-shadow: 0 0 15px var(--neon-blue), 0 0 5px #fff;
            animation: scan 4s infinite linear; z-index: 5;
        }
        @keyframes scan { 0% { top: -10%; } 100% { top: 110%; } }

        .portrait-frame::after {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: repeating-linear-gradient(0deg, rgba(0, 0, 0, 0.15), rgba(0, 0, 0, 0.15) 1px, transparent 1px, transparent 2px);
            z-index: 2; pointer-events: none;
        }
        
        .portrait-gradient {
            position: absolute; bottom: 0; left: 0; right: 0; height: 70%;
            background: linear-gradient(to top, var(--bg-deep) 10%, transparent 100%); z-index: 3;
        }

        .math-box {
            background-color: rgba(0, 0, 0, 0.4); border: 1px solid var(--border-subtle);
            padding: 15px; border-radius: 6px; color: var(--neon-blue);
            font-family: monospace; font-size: 0.9rem; text-align: center;
        }
        
        .injury-scroll::-webkit-scrollbar { width: 6px; }
        .injury-scroll::-webkit-scrollbar-track { background: rgba(0,0,0,0.2); border-radius: 4px; }
        .injury-scroll::-webkit-scrollbar-thumb { background: var(--border-subtle); border-radius: 4px; }
        .injury-scroll::-webkit-scrollbar-thumb:hover { background: var(--neon-blue); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark sticky-top glass-panel rounded-0 border-top-0 border-start-0 border-end-0 mb-4" style="border-bottom-color: var(--neon-blue) !important; z-index: 1000;">
    <div class="container-fluid px-4 py-2">
        <span class="navbar-brand mb-0 h3 brand-text">
            <span style="color: #fff;">PRO QUANT</span> <span class="text-cyan">ENGINE_</span>
        </span>
        <div>
            <a href="{{ url('/test-bet') }}" class="btn btn-scan px-4 py-2 fw-bold text-decoration-none">Scan Live Matrix</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-lg-5 py-3">

    <!-- LIVE ODDS SCANNER -->
    <div class="d-flex align-items-center mb-4">
        <div class="h3 mb-0 brand-text text-white">LIVE SCANNERS</div>
        <div class="ms-3 flex-grow-1" style="height: 1px; background: var(--border-subtle);"></div>
    </div>
    
    <div class="row g-3 mb-5">
        @if(isset($games))
            @foreach($games as $game)
                <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                    <div class="glass-panel compact-card h-100 d-flex flex-column">
                        <h6 class="text-white pb-2 mb-3 text-center border-bottom" style="border-color: var(--border-subtle) !important;">
                            <span style="color: var(--neon-red);" class="fw-bold">{{ $game['awayTeam'] }}</span> <br> 
                            <span style="color: var(--neon-green);" class="fw-bold">{{ $game['homeTeam'] }}</span>
                        </h6>
                        
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Sys:</span>
                            <strong class="text-cyan">{{ $game['projectedSpread'] > 0 ? '+' . $game['projectedSpread'] : $game['projectedSpread'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Line:</span>
                            <strong class="text-white">{{ $game['bookieSpread'] }}</strong>
                        </div>

                        @if($game['isPlusEV'])
                            <div class="mt-auto p-2 text-center rounded" style="background: rgba(0, 255, 136, 0.1); border: 1px solid rgba(0, 255, 136, 0.3);">
                                <small class="d-block fw-bold mb-1" style="color: var(--neon-green); font-size: 0.65rem;">+EV EDGE</small>
                                <span class="fw-bold text-white">₱{{ number_format($game['suggestedBet'], 0) }}</span>
                            </div>
                        @else
                            <div class="mt-auto p-2 text-center rounded" style="background: rgba(255, 255, 255, 0.03);">
                                <small class="d-block mb-1" style="color: #666; font-size: 0.65rem;">NO EDGE</small>
                                <span class="fw-bold" style="color: #444;">₱0</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif

        @if(empty($games))
            <div class="col-12 text-center py-4 glass-panel">
                <h6 class="text-muted brand-text mb-0">NO ACTIVE DATA STREAMS DETECTED</h6>
            </div>
        @endif
    </div>

    <!-- GLOBAL CASUALTY WIDGET -->
    <div class="d-flex align-items-center mb-4 mt-2 pt-2">
        <div class="h3 mb-0 brand-text text-white">📡 GLOBAL CASUALTY REPORT</div>
        <div class="ms-3 flex-grow-1" style="height: 1px; background: var(--border-subtle);"></div>
    </div>

    <div class="row mb-5">
        <div class="col-12">
            <div class="glass-panel p-4">
                <p class="text-muted small mb-3" style="font-family: monospace;">SYSTEM STATUS: API LINK ACTIVE // HIGHLIGHTING ELITE TIERS AFFECTING CALCULATIONS</p>
                
                <div class="row g-3 injury-scroll" style="max-height: 380px; overflow-y: auto; padding-right: 10px;">
                    @if(isset($globalInjuries) && count($globalInjuries) > 0)
                        @foreach($globalInjuries as $injury)
                            @php 
                                $isStar = array_key_exists($injury['player_name'], $starWeights);
                                $penalty = $isStar ? $starWeights[$injury['player_name']] : 0;
                            @endphp
                            
                            <div class="col-md-4 col-lg-3">
                                <div class="p-3 rounded border d-flex justify-content-between align-items-center" 
                                     style="{{ $isStar ? 'background: rgba(255, 51, 102, 0.08); border-color: rgba(255, 51, 102, 0.5) !important;' : 'background: rgba(255, 255, 255, 0.02); border-color: var(--border-subtle) !important;' }}">
                                    
                                    <div>
                                        <strong class="d-block" style="{{ $isStar ? 'color: var(--text-main);' : 'color: var(--text-muted);' }} font-size: 0.95rem;">
                                            {{ $injury['player_name'] }}
                                        </strong>
                                        <small class="text-uppercase" style="color: #666; font-size: 0.75rem;">{{ $injury['team_name'] }}</small>
                                    </div>
                                    
                                    @if($isStar && $injury['status'] === 'Out')
                                        <span class="badge" style="background: rgba(255,51,102,0.2); color: var(--neon-red); border: 1px solid var(--neon-red);">
                                            -{{ number_format($penalty, 3) }}
                                        </span>
                                    @else
                                        <span class="badge" style="background: rgba(255,255,255,0.05); color: #666; border: 1px solid #333;">
                                            {{ $injury['status'] }}
                                        </span>
                                    @endif
                                    
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12 text-center py-3">
                            <p class="text-muted mb-0 small" style="font-style: italic;">API Stream clear. No active injuries detected on today's slate.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- COMMAND CENTER HUD -->
    <div class="d-flex align-items-center mb-4 mt-5 pt-2">
        <div class="h3 mb-0 brand-text text-white">SYSTEM OVERRIDE</div>
        <div class="ms-3 flex-grow-1" style="height: 1px; background: var(--border-subtle);"></div>
    </div>

    @if(session('success'))
        <div class="alert text-white py-3 fw-bold mb-4 glass-panel" style="background: rgba(0, 255, 136, 0.15); border-color: var(--neon-green);">
            ✓ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert text-white py-3 fw-bold mb-4 glass-panel" style="background: rgba(255, 51, 102, 0.15); border-color: var(--neon-red);">
            ⚠ {{ session('error') }}
        </div>
    @endif

    <div class="row g-4 mb-5">
        
        <!-- THE FORM HUD -->
        <div class="col-lg-8">
            <div class="glass-panel p-4 p-md-5 h-100 position-relative">
                <div class="position-absolute top-0 end-0 p-3 text-muted" style="font-family: monospace; font-size: 0.7rem;">PORT: 8000 // STATUS: READY</div>
                
                <h4 class="brand-text text-cyan mb-4">INPUT BOX SCORE DATA</h4>
                <form action="{{ route('teams.game') }}" method="POST">
                    @csrf
                    <div class="row g-5">
                        
                        <!-- AWAY DATA -->
                        <div class="col-md-6 position-relative">
                            <div class="d-none d-md-block position-absolute end-0 top-0 bottom-0" style="width: 1px; background: var(--border-subtle);"></div>
                            <span class="d-inline-block px-2 py-1 mb-3 fw-bold rounded" style="background: rgba(255,51,102,0.1); color: var(--neon-red); font-size: 0.75rem; letter-spacing: 1px;">AWAY TEAM</span>
                            
                            <select name="away[team_id]" class="form-select mb-4 py-2" required>
                                <option value="">Target Franchise...</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                            
                            <div class="d-flex justify-content-between gap-2">
                                <div><label class="input-label d-block text-center mb-2">PTS</label><input type="number" name="away[pts]" class="form-control text-center px-1" required placeholder="0"></div>
                                <div><label class="input-label d-block text-center mb-2">FGA</label><input type="number" name="away[fga]" class="form-control text-center px-1" required placeholder="0"></div>
                                <div><label class="input-label d-block text-center mb-2">OREB</label><input type="number" name="away[oreb]" class="form-control text-center px-1" required placeholder="0"></div>
                                <div><label class="input-label d-block text-center mb-2">TOV</label><input type="number" name="away[tov]" class="form-control text-center px-1" required placeholder="0"></div>
                                <div><label class="input-label d-block text-center mb-2">FTA</label><input type="number" name="away[fta]" class="form-control text-center px-1" required placeholder="0"></div>
                            </div>
                        </div>

                        <!-- HOME DATA -->
                        <div class="col-md-6">
                            <span class="d-inline-block px-2 py-1 mb-3 fw-bold rounded" style="background: rgba(0,255,136,0.1); color: var(--neon-green); font-size: 0.75rem; letter-spacing: 1px;">HOME TEAM</span>
                            
                            <select name="home[team_id]" class="form-select mb-4 py-2" required>
                                <option value="">Target Franchise...</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                @endforeach
                            </select>
                            
                            <div class="d-flex justify-content-between gap-2">
                                <div><label class="input-label d-block text-center mb-2">PTS</label><input type="number" name="home[pts]" class="form-control text-center px-1" required placeholder="0"></div>
                                <div><label class="input-label d-block text-center mb-2">FGA</label><input type="number" name="home[fga]" class="form-control text-center px-1" required placeholder="0"></div>
                                <div><label class="input-label d-block text-center mb-2">OREB</label><input type="number" name="home[oreb]" class="form-control text-center px-1" required placeholder="0"></div>
                                <div><label class="input-label d-block text-center mb-2">TOV</label><input type="number" name="home[tov]" class="form-control text-center px-1" required placeholder="0"></div>
                                <div><label class="input-label d-block text-center mb-2">FTA</label><input type="number" name="home[fta]" class="form-control text-center px-1" required placeholder="0"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-5 text-end">
                        <button type="submit" class="btn btn-scan px-5 py-2">EXECUTE SYNC</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ANIMATED PORTRAIT CARD (THE KING) -->
        <div class="col-lg-4">
            <div class="portrait-frame h-100">
                <div class="scanline"></div>
                <img src="https://images.unsplash.com/photo-1504450758481-7338eba7524a?q=80&w=800&auto=format&fit=crop" alt="The King" class="img-fluid w-100 h-100" style="object-fit: cover; filter: grayscale(100%) contrast(130%) brightness(0.5);">
                
                <div class="portrait-gradient"></div>
                <div class="position-absolute bottom-0 w-100 p-4" style="z-index: 10;">
                    <div class="d-flex align-items-center mb-1">
                        <div class="rounded-circle me-2" style="width: 8px; height: 8px; background: var(--neon-green); box-shadow: 0 0 10px var(--neon-green); animation: pulse 1.5s infinite;"></div>
                        <span class="text-white fw-bold" style="letter-spacing: 1px; font-size: 0.8rem;">ENGINE ONLINE</span>
                    </div>
                    <h2 class="brand-text text-cyan mb-0">THE KING</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- DATABANKS -->
    <div class="row mt-5 pt-4">
        <!-- GLOBAL MEMORY -->
        <div class="col-lg-6 pe-lg-4 mb-5">
            <div class="d-flex align-items-center mb-4">
                <div class="h4 mb-0 brand-text text-white">MEMORY BANK</div>
                <div class="ms-3 flex-grow-1" style="height: 1px; background: var(--border-subtle);"></div>
            </div>
            
            <div class="glass-panel p-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 text-center">
                        <thead class="table-custom-header">
                            <tr>
                                <th class="text-start ps-4">Franchise</th>
                                <th>Off PPP</th>
                                <th>Def PPP</th>
                                <th class="pe-4">Pace</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teams as $team)
                            <tr>
                                <td class="fw-bold text-start ps-4 text-white brand-text">{{ $team->name }}</td>
                                <td style="color: var(--neon-green);">{{ number_format($team->manual_off_ppp ?? 1.150, 3) }}</td>
                                <td style="color: var(--neon-red);">{{ number_format($team->manual_def_ppp ?? 1.150, 3) }}</td>
                                <td class="text-white pe-4">{{ number_format($team->manual_pace ?? 100.0, 1) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 20-GAME ROLLING ARCHIVE -->
        <div class="col-lg-6 mb-5">
            <div class="d-flex align-items-center mb-4">
                <div class="h4 mb-0 brand-text text-white">20-GAME ROLLING ARCHIVE</div>
                <div class="ms-3 flex-grow-1" style="height: 1px; background: var(--border-subtle);"></div>
            </div>

            <div class="accordion glass-panel" id="historyAccordion">
                @foreach($teams as $team)
                    @if(isset($teamLogs[$team->id]) && $teamLogs[$team->id]->count() > 0)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-{{ $team->id }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $team->id }}">
                                    {{ $team->name }} 
                                    <span class="ms-auto me-3 px-2 py-1 rounded" style="background: rgba(255,255,255,0.1); font-size: 0.7rem; font-family: 'Inter';">
                                        {{ $teamLogs[$team->id]->count() }}/20
                                    </span>
                                </button>
                            </h2>
                            <div id="collapse-{{ $team->id }}" class="accordion-collapse collapse" data-bs-parent="#historyAccordion">
                                <div class="accordion-body p-0">
                                    <table class="table table-sm mb-0 text-center" style="font-size: 0.85rem;">
                                        <thead style="background: rgba(0,0,0,0.3);">
                                            <tr>
                                                <th class="border-bottom-0 py-2 text-muted">LOC</th>
                                                <th class="border-bottom-0 py-2 text-muted">DATE</th>
                                                <th class="border-bottom-0 py-2 text-muted">OFF</th>
                                                <th class="border-bottom-0 py-2 text-muted">DEF</th>
                                                <th class="border-bottom-0 py-2 text-muted">PACE</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($teamLogs[$team->id] as $log)
                                                <tr>
                                                    <td>
                                                        @if(isset($log->is_home))
                                                            {!! $log->is_home ? '<span style="color: var(--neon-green); font-weight: bold;">H</span>' : '<span style="color: var(--neon-red); font-weight: bold;">A</span>' !!}
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-muted">{{ \Carbon\Carbon::parse($log->game_date)->format('M d') }}</td>
                                                    <td class="text-white">{{ number_format($log->offensive_ppp, 3) }}</td>
                                                    <td class="text-white">{{ number_format($log->defensive_ppp, 3) }}</td>
                                                    <td class="text-white">{{ number_format($log->pace, 1) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- SYSTEM DICTIONARY & ARCHITECTURE -->
    <div class="d-flex align-items-center mb-4 mt-4">
        <div class="h3 mb-0 brand-text text-white">SYSTEM ARCHITECTURE</div>
        <div class="ms-3 flex-grow-1" style="height: 1px; background: var(--border-subtle);"></div>
    </div>

    <div class="row g-4 mb-5 pb-5">
        
        <div class="col-lg-4">
            <div class="glass-panel p-4 h-100">
                <h5 class="brand-text text-cyan mb-3 border-bottom pb-2" style="border-color: var(--border-subtle) !important;">📊 RAW BOX SCORE</h5>
                <ul class="list-unstyled mb-0" style="font-size: 0.85rem; color: var(--text-muted);">
                    <li class="mb-2"><strong class="text-white">PTS:</strong> Total points scored.</li>
                    <li class="mb-2"><strong class="text-white">FGM/FGA:</strong> Field Goals Made/Attempted.</li>
                    <li class="mb-2"><strong class="text-white">OREB:</strong> Offensive Rebounds. Getting the ball back.</li>
                    <li class="mb-2"><strong class="text-white">TOV:</strong> Turnovers. Losing possession before a shot.</li>
                    <li class="mb-2"><strong class="text-white">FTA:</strong> Free Throws Attempted.</li>
                    <li class="mb-2"><strong class="text-cyan">POSS:</strong> Possessions. The total number of times a team has the ball and attempts to score.</li>
                    <li class="mb-0"><strong class="text-cyan">TS% / eFG%:</strong> True Shooting and Effective Field Goal %. Advanced shooting efficiency metrics.</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-panel p-4 h-100">
                <h5 class="brand-text text-cyan mb-3 border-bottom pb-2" style="border-color: var(--border-subtle) !important;">🧠 QUANT CONCEPTS</h5>
                <ul class="list-unstyled mb-0" style="font-size: 0.85rem; color: var(--text-muted);">
                    <li class="mb-3"><strong class="text-cyan">Quant (Quantitative Analyst):</strong> Using pure mathematics, data modeling, and algorithms to exploit betting markets, completely removing human emotion.</li>
                    <li class="mb-2"><strong class="text-white">Base PPP:</strong> Points Per Possession. The raw efficiency.</li>
                    <li class="mb-2"><strong class="text-white">FIFO Memory:</strong> Auto-drops Game 21 to stay accurate.</li>
                    <li class="mb-2"><strong class="text-neon-green" style="color: var(--neon-green);">+EV (Positive Expected Value):</strong> A bet that the math dictates will be profitable in the long run. The Holy Grail of Quants.</li>
                    <li class="mb-0"><strong class="text-neon-red" style="color: var(--neon-red);">-EV (Negative Expected Value):</strong> A mathematically losing bet. The bookie holds the advantage. A true quant never takes this bet.</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-panel p-4 h-100">
                <h5 class="brand-text text-cyan mb-3 border-bottom pb-2" style="border-color: var(--border-subtle) !important;">🔬 CORE MATH</h5>
                
                <span class="d-block text-white small mb-2 fw-bold">1. Raw Possessions</span>
                <div class="math-box mb-3">
                    Possessions = FGA - OREB + TOV + (0.44 * FTA)
                </div>

                <span class="d-block text-white small mb-2 fw-bold">2. Match Pace</span>
                <div class="math-box mb-3">
                    Game Pace = (Home Poss + Away Poss) / 2
                </div>

                <span class="d-block text-white small mb-2 fw-bold">3. System Spread</span>
                <div class="math-box">
                    Spread = (Home PPP - Away PPP) * Expected Pace
                </div>
            </div>
        </div>

    </div>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>