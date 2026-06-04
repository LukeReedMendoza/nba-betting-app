<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quant Engine - Raw Stats Input</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .small-input { width: 70px; padding: 2px; font-size: 14px; text-align: center; }
    </style>
</head>
<body class="bg-dark text-light p-4">
    <!-- THE QUANT ENGINE NAVIGATION BAR -->
<nav class="navbar navbar-dark bg-dark mb-4 border-bottom border-secondary shadow">
    <div class="container-fluid px-4 py-2">
        <span class="navbar-brand mb-0 h3 text-success fw-bold">🏀 Pro Quant Engine</span>
        <div>
            <a href="/admin/teams" class="btn btn-outline-info me-3 fw-bold">⚙️ Update Team Data</a>
            <a href="/test-bet" class="btn btn-success fw-bold shadow-sm">🔄 Scan Live Odds</a>
        </div>
    </div>
</nav>

    <div class="container-fluid">
        <h3 class="text-info mb-3">🏀 Quant Engine: Raw ESPN Stats Converter</h3>
        
        @if(session('success'))
            <div class="alert alert-success py-2">{{ session('success') }}</div>
        @endif

        <form action="/admin/teams" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table table-dark table-hover table-bordered align-middle text-center">
                    <thead class="table-secondary text-dark">
                        <tr>
                            <th rowspan="2" class="align-middle">Team Name</th>
                            <th colspan="5">Team Offense (Raw)</th>
                            <th colspan="5">Opponent / Defense (Raw)</th>
                            <th rowspan="2" class="align-middle">Avg Pace</th>
                        </tr>
                        <tr style="font-size: 12px;">
                            <th>PTS</th><th>FGA</th><th>OREB</th><th>TOV</th><th>FTA</th>
                            <th>PTS</th><th>FGA</th><th>OREB</th><th>TOV</th><th>FTA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teams as $team)
                        <tr>
                            <td class="fw-bold text-start text-warning">{{ $team->name }}</td>
                            
                            <td><input type="number" name="stats[{{ $team->id }}][pts]" class="form-control bg-dark text-light border-secondary small-input" value="110"></td>
                            <td><input type="number" name="stats[{{ $team->id }}][fga]" class="form-control bg-dark text-light border-secondary small-input" value="88"></td>
                            <td><input type="number" name="stats[{{ $team->id }}][oreb]" class="form-control bg-dark text-light border-secondary small-input" value="10"></td>
                            <td><input type="number" name="stats[{{ $team->id }}][tov]" class="form-control bg-dark text-light border-secondary small-input" value="14"></td>
                            <td><input type="number" name="stats[{{ $team->id }}][fta]" class="form-control bg-dark text-light border-secondary small-input" value="22"></td>

                            <td><input type="number" name="stats[{{ $team->id }}][opp_pts]" class="form-control bg-dark text-light border-secondary small-input" value="110"></td>
                            <td><input type="number" name="stats[{{ $team->id }}][opp_fga]" class="form-control bg-dark text-light border-secondary small-input" value="88"></td>
                            <td><input type="number" name="stats[{{ $team->id }}][opp_oreb]" class="form-control bg-dark text-light border-secondary small-input" value="10"></td>
                            <td><input type="number" name="stats[{{ $team->id }}][opp_tov]" class="form-control bg-dark text-light border-secondary small-input" value="14"></td>
                            <td><input type="number" name="stats[{{ $team->id }}][opp_fta]" class="form-control bg-dark text-light border-secondary small-input" value="22"></td>

                            <td><input type="number" step="0.1" name="stats[{{ $team->id }}][pace]" class="form-control bg-dark text-light border-secondary small-input" value="{{ $team->manual_pace ?? 100.0 }}"></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="position-fixed bottom-0 end-0 p-4">
                <button type="submit" class="btn btn-success btn-lg shadow-lg">💾 Calculate & Save to Engine</button>
            </div>
        </form>
    </div>

</body>
</html>