<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NutriScan — Meal Tracker &amp; Nutrition Studio</title>
    <style>
        :root {
            --bg: #f2f7f4;
            --surface: rgba(255, 255, 255, 0.94);
            --surface-2: #f7fbf9;
            --text: #112118;
            --muted: #586c60;
            --line: #d9e6de;
            --green: #15803d;
            --green-bright: #16a34a;
            --green-soft: #dcfce7;
            --teal: #0f766e;
            --teal-soft: #ccfbf1;
            --amber: #b45309;
            --amber-soft: #fef3c7;
            --rose: #be123c;
            --rose-soft: #ffe4e6;
            --shadow-lg: 0 20px 45px -15px rgba(17, 33, 24, 0.10), 0 6px 16px -8px rgba(17, 33, 24, 0.05);
            --shadow-sm: 0 4px 12px rgba(17, 33, 24, 0.04);
            --r-xl: 22px;
            --r-lg: 16px;
            --r-md: 12px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, -apple-system, Arial, sans-serif;
            color: var(--text);
            background-color: var(--bg);
            background-image:
                radial-gradient(circle at 12% 10%, rgba(22, 163, 74, 0.15) 0%, transparent 38%),
                radial-gradient(circle at 88% 14%, rgba(15, 118, 110, 0.14) 0%, transparent 40%),
                radial-gradient(circle at 75% 88%, rgba(217, 119, 6, 0.08) 0%, transparent 36%),
                radial-gradient(rgba(21, 128, 61, 0.14) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 22px 22px;
            min-height: 100vh;
            padding: 28px 16px 56px;
            position: relative;
            overflow-x: hidden;
        }
        .decor-orb { position: fixed; border-radius: 999px; pointer-events: none; z-index: 0; filter: blur(55px); opacity: 0.55; }
        .orb-1 { width: 260px; height: 260px; top: -60px; left: -70px; background: #86efac; }
        .orb-2 { width: 240px; height: 240px; bottom: 40px; right: -60px; background: #99f6e4; }
        .app-shell { position: relative; z-index: 1; max-width: 1040px; margin: 0 auto; }
        .hero-header {
            background: linear-gradient(125deg, #0f3d2e 0%, #14532d 52%, #0f766e 100%);
            color: #fff; border-radius: var(--r-xl); padding: 24px 26px;
            box-shadow: var(--shadow-lg); position: relative; overflow: hidden; margin-bottom: 18px;
        }
        .hero-header::after {
            content: ""; position: absolute; width: 220px; height: 220px; right: -45px; top: -65px;
            border-radius: 50%; border: 28px solid rgba(255, 255, 255, 0.08); pointer-events: none;
        }
        .hero-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; position: relative; z-index: 1; }
        .brand-group { display: flex; align-items: center; gap: 14px; }
        .logo-mark {
            width: 50px; height: 50px; border-radius: 15px; background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28); backdrop-filter: blur(8px);
            display: grid; place-items: center; font-weight: 800; font-size: 19px;
        }
        .hero-title { margin: 0; font-size: 24px; font-weight: 800; letter-spacing: -0.02em; }
        .hero-sub { margin: 3px 0 0; font-size: 13px; color: rgba(255, 255, 255, 0.84); }
        .live-badge {
            display: inline-flex; align-items: center; gap: 8px; background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25); padding: 8px 14px; border-radius: 999px; font-size: 12px; font-weight: 600;
        }
        .pulse-dot { width: 8px; height: 8px; border-radius: 50%; background: #4ade80; box-shadow: 0 0 0 4px rgba(74, 222, 128, 0.25); }
        .stats-strip { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 20px; }
        @media (min-width: 720px) { .stats-strip { grid-template-columns: repeat(4, 1fr); } }
        .stat-card {
            background: var(--surface); border: 1px solid var(--line); border-radius: var(--r-md);
            padding: 14px 16px; box-shadow: var(--shadow-sm); border-top: 3px solid var(--green-bright);
        }
        .stat-card:nth-child(2) { border-top-color: var(--teal); }
        .stat-card:nth-child(3) { border-top-color: var(--amber); }
        .stat-card:nth-child(4) { border-top-color: #2563eb; }
        .stat-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted); }
        .stat-num { margin-top: 4px; font-size: 20px; font-weight: 800; color: var(--text); }
        .main-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
        @media (min-width: 860px) { .main-grid { grid-template-columns: 0.95fr 1.15fr; align-items: start; } }
        .panel {
            background: var(--surface); border: 1px solid var(--line); border-radius: var(--r-xl);
            padding: 24px; box-shadow: var(--shadow-lg); backdrop-filter: blur(10px);
        }
        .panel-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 6px; }
        .panel-title { margin: 0; font-size: 18px; font-weight: 700; }
        .tag-accent { font-size: 11px; font-weight: 700; color: var(--teal); background: var(--teal-soft); padding: 4px 10px; border-radius: 999px; }
        .panel-desc { margin: 0 0 18px; font-size: 13px; color: var(--muted); }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); margin-bottom: 6px; }
        input[type="number"], input[type="text"] {
            width: 100%; padding: 12px 14px; font-size: 14px; color: var(--text);
            background: var(--surface-2); border: 1.5px solid var(--line); border-radius: var(--r-md); transition: all 0.16s ease;
        }
        input:focus { outline: none; background: #fff; border-color: var(--green-bright); box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.14); }
        .quick-section-label { font-size: 11px; font-weight: 700; color: var(--muted); margin: 10px 0 6px; }
        .chip-row { display: flex; flex-wrap: wrap; gap: 7px; }
        .chip {
            border: 1px solid var(--line); background: var(--surface-2); color: var(--text);
            border-radius: 999px; padding: 6px 12px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;
        }
        .chip:hover { background: var(--green-soft); border-color: #86efac; color: var(--green); transform: translateY(-1px); }
        .submit-btn {
            width: 100%; margin-top: 10px; padding: 13px 18px; border: none; border-radius: var(--r-md);
            background: linear-gradient(135deg, var(--green) 0%, var(--green-bright) 55%, var(--teal) 100%);
            color: #fff; font-size: 14px; font-weight: 700; cursor: pointer;
            box-shadow: 0 10px 20px -6px rgba(21, 128, 61, 0.45); transition: transform 0.14s ease, filter 0.14s ease;
        }
        .submit-btn:hover { transform: translateY(-1.5px); filter: brightness(1.03); }
        .result-card {
            display: none; margin-top: 18px; padding: 16px; border-radius: var(--r-lg);
            background: linear-gradient(180deg, #f0fdf4 0%, #f7fee7 100%); border: 1px solid #bbf7d0;
        }
        .result-card.is-error { background: var(--rose-soft); border-color: #fecdd3; color: var(--rose); }
        .result-title { font-size: 13px; font-weight: 800; color: var(--green); margin-bottom: 10px; }
        .result-card.is-error .result-title { color: var(--rose); }
        .macro-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 10px; }
        .macro-item { background: #fff; border: 1px solid #d9f2e1; border-radius: 10px; padding: 10px 8px; text-align: center; }
        .macro-k { display: block; font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--muted); }
        .macro-v { display: block; font-size: 16px; font-weight: 800; margin-top: 2px; }
        .feedback-box { background: rgba(255, 255, 255, 0.85); border: 1px solid #dcfce7; border-radius: 10px; padding: 10px 12px; font-size: 13px; line-height: 1.45; }
        .table-shell { border: 1px solid var(--line); border-radius: var(--r-lg); overflow-x: auto; background: #fff; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead th {
            background: var(--surface-2); color: var(--muted); font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.04em; text-align: left; padding: 12px 14px; border-bottom: 1px solid var(--line); white-space: nowrap;
        }
        tbody td { padding: 12px 14px; border-bottom: 1px solid #edf3ef; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #f5fbf7; }
        .meal-name { font-weight: 700; color: var(--text); display: block; }
        .user-pill { display: inline-block; margin-top: 3px; font-size: 11px; font-weight: 600; color: var(--teal); background: var(--teal-soft); padding: 2px 8px; border-radius: 999px; }
        .kcal-badge { font-weight: 800; color: var(--green); }
        .sugar-badge { display: inline-block; font-size: 12px; font-weight: 700; color: var(--amber); background: var(--amber-soft); padding: 3px 8px; border-radius: 999px; white-space: nowrap; }
        .sodium-txt { font-weight: 600; color: #334155; white-space: nowrap; }
        .empty-msg { text-align: center; padding: 28px 16px; color: var(--muted); font-size: 13px; }
    </style>
</head>
<body>
    <div class="decor-orb orb-1"></div>
    <div class="decor-orb orb-2"></div>

    @php
        $totalMeals = $meals->count();
        $totalCalories = $meals->sum('calories');
        $totalSugar = round($meals->sum('sugar'), 1);
        $totalSodium = $meals->sum('sodium');
    @endphp

    <div class="app-shell">
        <header class="hero-header">
            <div class="hero-top">
                <div class="brand-group">
                    <div class="logo-mark">NS</div>
                    <div>
                        <h1 class="hero-title">NutriScan</h1>
                        <p class="hero-sub">Smart Meal Nutrition Estimator &amp; History Dashboard</p>
                    </div>
                </div>
                <div class="live-badge">
                    <span class="pulse-dot"></span>
                    <span>Laravel + MySQL Active</span>
                </div>
            </div>
        </header>

        <section class="stats-strip" aria-label="Nutrition overview">
            <div class="stat-card">
                <span class="stat-label">Logged Meals</span>
                <div class="stat-num" id="statMeals">{{ $totalMeals }}</div>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total Calories</span>
                <div class="stat-num" id="statCalories">{{ $totalCalories }} <span style="font-size:12px;font-weight:600;color:var(--muted);">kcal</span></div>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total Sugar</span>
                <div class="stat-num" id="statSugar">{{ $totalSugar }} <span style="font-size:12px;font-weight:600;color:var(--muted);">g</span></div>
            </div>
            <div class="stat-card">
                <span class="stat-label">Total Sodium</span>
                <div class="stat-num" id="statSodium">{{ $totalSodium }} <span style="font-size:12px;font-weight:600;color:var(--muted);">mg</span></div>
            </div>
        </section>

        <div class="main-grid">
            <section class="panel">
                <div class="panel-head">
                    <h2 class="panel-title">Analyze New Meal</h2>
                    <span class="tag-accent">Instant Scan</span>
                </div>
                <p class="panel-desc">Ilagay ang pagkain o inumin mo para sukatin ang calories, sugar, at sodium.</p>

                <form id="mealForm">
                    <div class="field">
                        <label for="user_id">User ID</label>
                        <input type="number" id="user_id" name="user_id" value="1" min="1" required>
                    </div>

                    <div class="field">
                        <label for="meal_description">Meal Description</label>
                        <input type="text" id="meal_description" name="meal_description" placeholder="e.g., rice, chicken, milk tea" required>

                        <div class="quick-section-label">Quick Presets:</div>
                        <div class="chip-row">
                            <button type="button" class="chip" data-meal="rice, chicken">rice, chicken</button>
                            <button type="button" class="chip" data-meal="rice, egg, milk tea">rice, egg, milk tea</button>
                            <button type="button" class="chip" data-meal="burger, fries, soda">burger, fries, soda</button>
                            <button type="button" class="chip" data-meal="salad, bread">salad, bread</button>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">Analyze &amp; Save Meal</button>
                </form>

                <div id="resultBox" class="result-card"></div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <h2 class="panel-title">Meal History</h2>
                    <span class="tag-accent">Persistent Log</span>
                </div>
                <p class="panel-desc">Pinakabagong meals na naka-save sa iyong database.</p>

                <div class="table-shell">
                    <table>
                        <thead>
                            <tr>
                                <th>Meal &amp; User</th>
                                <th>Calories</th>
                                <th>Sugar</th>
                                <th>Sodium</th>
                                <th>Feedback</th>
                            </tr>
                        </thead>
                        <tbody id="historyBody">
                            @forelse($meals as $meal)
                                <tr>
                                    <td>
                                        <span class="meal-name">{{ $meal->meal_description }}</span>
                                        <span class="user-pill">User #{{ $meal->user_id }}</span>
                                    </td>
                                    <td><span class="kcal-badge">{{ $meal->calories }} kcal</span></td>
                                    <td><span class="sugar-badge">{{ $meal->sugar }} g</span></td>
                                    <td><span class="sodium-txt">{{ $meal->sodium }} mg</span></td>
                                    <td>{{ $meal->feedback }}</td>
                                </tr>
                            @empty
                                <tr id="emptyRow">
                                    <td colspan="5" class="empty-msg">Wala pang naka-save na meal. Subukang mag-log sa kaliwa.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
<script>
        const form = document.getElementById('mealForm');
        const resultBox = document.getElementById('resultBox');
        const historyBody = document.getElementById('historyBody');
        const mealInput = document.getElementById('meal_description');
        const userIdInput = document.getElementById('user_id');

        let mealsCount = {{ $totalMeals }};
        let caloriesSum = {{ $totalCalories }};
        let sugarSum = {{ $totalSugar }};
        let sodiumSum = {{ $totalSodium }};

        document.querySelectorAll('.chip').forEach((chip) => {
            chip.addEventListener('click', () => {
                mealInput.value = chip.dataset.meal;
                mealInput.focus();
            });
        });

        function esc(str) {
            const el = document.createElement('div');
            el.textContent = str ?? '';
            return el.innerHTML;
        }

        function refreshStats(cal, sug, sod) {
            mealsCount += 1;
            caloriesSum += Number(cal) || 0;
            sugarSum = Math.round((sugarSum + (Number(sug) || 0)) * 10) / 10;
            sodiumSum += Number(sod) || 0;

            document.getElementById('statMeals').textContent = mealsCount;
            document.getElementById('statCalories').innerHTML =
                caloriesSum + ' <span style="font-size:12px;font-weight:600;color:var(--muted);">kcal</span>';
            document.getElementById('statSugar').innerHTML =
                sugarSum + ' <span style="font-size:12px;font-weight:600;color:var(--muted);">g</span>';
            document.getElementById('statSodium').innerHTML =
                sodiumSum + ' <span style="font-size:12px;font-weight:600;color:var(--muted);">mg</span>';
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const userIdVal = userIdInput.value;
            const mealDescVal = mealInput.value.trim();
            if (!mealDescVal) return;

            try {
                const res = await fetch('/meals', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        user_id: userIdVal,
                        meal_description: mealDescVal,
                    }),
                });

                const json = await res.json();

                if (!res.ok) {
                    resultBox.style.display = 'block';
                    resultBox.className = 'result-card is-error';
                    resultBox.innerHTML =
                        '<div class="result-title">Error (' + esc(res.status) + ')</div>' +
                        '<div>' + esc(json.message || 'Pakisuri ang iyong input.') + '</div>';
                    return;
                }

                const d = json.data;
                resultBox.style.display = 'block';
                resultBox.className = 'result-card';
                resultBox.innerHTML =
                    '<div class="result-title">' + esc(json.message || 'Meal analyzed and saved.') + '</div>' +
                    '<div class="macro-grid">' +
                        '<div class="macro-item"><span class="macro-k">Calories</span><span class="macro-v" style="color:var(--green);">' + esc(d.calories) + ' kcal</span></div>' +
                        '<div class="macro-item"><span class="macro-k">Sugar</span><span class="macro-v" style="color:var(--amber);">' + esc(d.sugar) + ' g</span></div>' +
                        '<div class="macro-item"><span class="macro-k">Sodium</span><span class="macro-v" style="color:var(--teal);">' + esc(d.sodium) + ' mg</span></div>' +
                    '</div>' +
                    '<div class="feedback-box"><strong>Feedback:</strong> ' + esc(d.feedback) + '</div>';

                const emptyRow = document.getElementById('emptyRow');
                if (emptyRow) emptyRow.remove();

                const newRow =
                    '<tr>' +
                        '<td><span class="meal-name">' + esc(d.meal_description) + '</span><span class="user-pill">User #' + esc(d.user_id) + '</span></td>' +
                        '<td><span class="kcal-badge">' + esc(d.calories) + ' kcal</span></td>' +
                        '<td><span class="sugar-badge">' + esc(d.sugar) + ' g</span></td>' +
                        '<td><span class="sodium-txt">' + esc(d.sodium) + ' mg</span></td>' +
                        '<td>' + esc(d.feedback) + '</td>' +
                    '</tr>';

                historyBody.insertAdjacentHTML('afterbegin', newRow);
                refreshStats(d.calories, d.sugar, d.sodium);

                mealInput.value = '';
                mealInput.focus();
            } catch (err) {
                resultBox.style.display = 'block';
                resultBox.className = 'result-card is-error';
                resultBox.innerHTML =
                    '<div class="result-title">Request Failed</div>' +
                    '<div>' + esc(err.message) + '</div>';
            }
        });
    </script>
</body>
</html>


