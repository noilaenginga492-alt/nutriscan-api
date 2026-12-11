<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NutriScan</title>
    <style>
        :root {
            --bg: #eef6f1;
            --surface: #ffffff;
            --surface-2: #f6fbf8;
            --text: #102318;
            --muted: #586e61;
            --line: #d6e6dc;
            --green: #15803d;
            --green-bright: #16a34a;
            --green-soft: #dcfce7;
            --teal: #0f766e;
            --amber: #b45309;
            --amber-soft: #fef3c7;
            --rose: #be123c;
            --rose-soft: #ffe4e6;
            --shadow: 0 20px 45px -16px rgba(16, 35, 24, 0.12);
            --r-xl: 22px;
            --r-lg: 16px;
            --r-md: 12px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, -apple-system, Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 12% 15%, rgba(22, 163, 74, 0.14) 0%, transparent 40%),
                radial-gradient(circle at 88% 85%, rgba(15, 118, 110, 0.14) 0%, transparent 42%),
                var(--bg);
            min-height: 100vh;
            padding: 20px 16px 48px;
        }
        .app-shell {
            max-width: 980px;
            margin: 0 auto;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-xl);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .top-nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 24px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--line);
            background: var(--surface-2);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 17px;
            color: var(--text);
            text-decoration: none;
        }
        .brand-logo {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--green), var(--teal));
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 13px;
            font-weight: 800;
        }
        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .nav-btn {
            border: none;
            background: transparent;
            color: var(--muted);
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.16s ease;
        }
        .nav-btn:hover {
            color: var(--text);
            background: #e6f1eb;
        }
        .nav-btn.active {
            background: var(--green);
            color: #fff;
        }
        .content-area {
            padding: 26px 24px 30px;
        }
        .view-panel {
            display: none;
            animation: fadeIn 0.2s ease;
        }
        .view-panel.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hero-banner {
            background: linear-gradient(130deg, #0f3d2e 0%, #14532d 55%, #0f766e 100%);
            color: #fff;
            border-radius: var(--r-lg);
            padding: 28px;
            margin-bottom: 20px;
        }
        .hero-banner h1 {
            margin: 0 0 8px;
            font-size: 28px;
            letter-spacing: -0.02em;
        }
        .hero-banner p {
            margin: 0 0 18px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.86);
            max-width: 560px;
            line-height: 1.5;
        }
        .action-pill {
            border: none;
            background: #fff;
            color: var(--green);
            font-weight: 800;
            font-size: 13px;
            padding: 10px 18px;
            border-radius: 999px;
            cursor: pointer;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        @media (min-width: 700px) {
            .stats-grid { grid-template-columns: repeat(4, 1fr); }
        }
        .stat-box {
            background: var(--surface-2);
            border: 1px solid var(--line);
            border-top: 3px solid var(--green-bright);
            border-radius: var(--r-md);
            padding: 16px;
        }
        .stat-box:nth-child(2) { border-top-color: var(--teal); }
        .stat-box:nth-child(3) { border-top-color: var(--amber); }
        .stat-box:nth-child(4) { border-top-color: #2563eb; }
        .stat-lbl { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; }
        .stat-val { font-size: 22px; font-weight: 800; margin-top: 4px; }
        .section-title { margin: 0 0 4px; font-size: 21px; }
        .section-sub { margin: 0 0 18px; font-size: 13px; color: var(--muted); }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--muted); margin-bottom: 6px; }
        input {
            width: 100%; padding: 12px 14px; border: 1.5px solid var(--line);
            border-radius: var(--r-md); font-size: 14px; background: var(--surface-2);
        }
        input:focus { outline: none; background: #fff; border-color: var(--green-bright); }
        .chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
        .chip {
            border: 1px solid var(--line); background: #fff; padding: 6px 12px;
            border-radius: 999px; font-size: 12px; font-weight: 600; cursor: pointer;
        }
        .chip:hover { background: var(--green-soft); color: var(--green); border-color: #86efac; }
        .btn-primary {
            width: 100%; padding: 13px; border: none; border-radius: var(--r-md);
            background: linear-gradient(135deg, var(--green), var(--teal));
            color: #fff; font-weight: 700; font-size: 14px; cursor: pointer; margin-top: 8px;
        }
        .result-box {
            display: none; margin-top: 16px; padding: 16px; border-radius: var(--r-lg);
            background: #f0fdf4; border: 1px solid #bbf7d0;
        }
        .result-box.is-error { background: var(--rose-soft); border-color: #fecdd3; color: var(--rose); }
        .macro-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin: 10px 0; }
        .macro-pill { background: #fff; border-radius: 10px; padding: 10px; text-align: center; border: 1px solid #d9f2e1; }
        .table-wrap { border: 1px solid var(--line); border-radius: var(--r-lg); max-height: 420px; overflow: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background: var(--surface-2); text-align: left; padding: 12px 14px; font-size: 11px; text-transform: uppercase; color: var(--muted); position: sticky; top: 0; }
        td { padding: 12px 14px; border-top: 1px solid #edf3ef; }
        .badge-kcal { font-weight: 800; color: var(--green); }
        .badge-sugar { background: var(--amber-soft); color: var(--amber); padding: 3px 8px; border-radius: 999px; font-weight: 700; font-size: 12px; }
    </style>
</head>
<body>
    @php
        $totalMeals = $meals->count();
        $totalCalories = $meals->sum('calories');
        $totalSugar = round($meals->sum('sugar'), 1);
        $totalSodium = $meals->sum('sodium');
    @endphp

    <div class="app-shell">
        <header class="top-nav">
            <a href="#overview" class="brand" onclick="openTab('overview'); return false;">
                <div class="brand-logo">NS</div>
                <span>NutriScan</span>
            </a>
            <nav class="nav-links" aria-label="Main Navigation">
                <button type="button" class="nav-btn active" data-tab="overview">Overview</button>
                <button type="button" class="nav-btn" data-tab="scan-meal">Scan Meal</button>
                <button type="button" class="nav-btn" data-tab="meal-history">Meal History</button>
            </nav>
        </header>

        <main class="content-area">
            <!-- OVERVIEW ONLY -->
            <section class="view-panel active" id="panel-overview">
                <div class="hero-banner">
                    <h1>Smart Meal Nutrition Tracker</h1>
                    <p>Suriin ang calories, sugar, at sodium ng bawat pagkain at i-save nang direkta sa iyong database.</p>
                    <button type="button" class="action-pill" onclick="openTab('scan-meal')">Scan Meal</button>
                </div>

                <div class="stats-grid">
                    <div class="stat-box">
                        <div class="stat-lbl">Logged Meals</div>
                        <div class="stat-val" id="statMeals">{{ $totalMeals }}</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-lbl">Total Calories</div>
                        <div class="stat-val" id="statCalories">{{ $totalCalories }} kcal</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-lbl">Total Sugar</div>
                        <div class="stat-val" id="statSugar">{{ $totalSugar }} g</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-lbl">Total Sodium</div>
                        <div class="stat-val" id="statSodium">{{ $totalSodium }} mg</div>
                    </div>
                </div>
            </section>

            <!-- SCAN MEAL ONLY -->
            <section class="view-panel" id="panel-scan-meal">
                <h2 class="section-title">Scan Meal</h2>
                <p class="section-sub">Ilagay ang pagkain o inumin para makuha ang nutrition estimate.</p>

                <form id="mealForm">
                    <div class="field">
                        <label for="user_id">User ID</label>
                        <input type="number" id="user_id" name="user_id" value="1" min="1" required>
                    </div>

                    <div class="field">
                        <label for="meal_description">Meal Description</label>
                        <input type="text" id="meal_description" name="meal_description" placeholder="e.g., rice, chicken, milk tea" required>
                        <div class="chips">
                            <button type="button" class="chip" data-meal="rice, chicken">rice, chicken</button>
                            <button type="button" class="chip" data-meal="rice, egg, milk tea">rice, egg, milk tea</button>
                            <button type="button" class="chip" data-meal="burger, fries, soda">burger, fries, soda</button>
                            <button type="button" class="chip" data-meal="salad, bread">salad, bread</button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">Analyze &amp; Save Meal</button>
                </form>

                <div id="resultBox" class="result-box"></div>
            </section>

            <!-- MEAL HISTORY ONLY -->
            <section class="view-panel" id="panel-meal-history">
                <h2 class="section-title">Meal History</h2>
                <p class="section-sub">Mga naka-save na meals sa iyong database.</p>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Meal</th>
                                <th>User</th>
                                <th>Calories</th>
                                <th>Sugar</th>
                                <th>Sodium</th>
                                <th>Feedback</th>
                            </tr>
                        </thead>
                        <tbody id="historyBody">
                            @forelse($meals as $meal)
                                <tr>
                                    <td><strong>{{ $meal->meal_description }}</strong></td>
                                    <td>#{{ $meal->user_id }}</td>
                                    <td><span class="badge-kcal">{{ $meal->calories }} kcal</span></td>
                                    <td><span class="badge-sugar">{{ $meal->sugar }} g</span></td>
                                    <td>{{ $meal->sodium }} mg</td>
                                    <td>{{ $meal->feedback }}</td>
                                </tr>
                            @empty
                                <tr id="emptyRow">
                                    <td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">Wala pang naka-save na meal.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
   <script>
        const navBtns = document.querySelectorAll('.nav-btn');
        const panels = {
            'overview': document.getElementById('panel-overview'),
            'scan-meal': document.getElementById('panel-scan-meal'),
            'meal-history': document.getElementById('panel-meal-history'),
        };

        function openTab(tabName) {
            if (!panels[tabName]) return;
            Object.keys(panels).forEach((key) => {
                panels[key].classList.toggle('active', key === tabName);
            });
            navBtns.forEach((btn) => {
                btn.classList.toggle('active', btn.dataset.tab === tabName);
            });
        }

        navBtns.forEach((btn) => {
            btn.addEventListener('click', () => openTab(btn.dataset.tab));
        });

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
            document.getElementById('statCalories').textContent = caloriesSum + ' kcal';
            document.getElementById('statSugar').textContent = sugarSum + ' g';
            document.getElementById('statSodium').textContent = sodiumSum + ' mg';
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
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
                        user_id: userIdInput.value,
                        meal_description: mealDescVal,
                    }),
                });

                const json = await res.json();

                if (!res.ok) {
                    resultBox.style.display = 'block';
                    resultBox.className = 'result-box is-error';
                    resultBox.innerHTML = '<strong>Error (' + esc(res.status) + '):</strong> ' + esc(json.message || 'Invalid input.');
                    return;
                }

                const d = json.data;
                resultBox.style.display = 'block';
                resultBox.className = 'result-box';
                resultBox.innerHTML =
                    '<strong style="color:var(--green);">' + esc(json.message || 'Meal analyzed and saved.') + '</strong>' +
                    '<div class="macro-row">' +
                        '<div class="macro-pill"><small>Calories</small><br><strong>' + esc(d.calories) + ' kcal</strong></div>' +
                        '<div class="macro-pill"><small>Sugar</small><br><strong>' + esc(d.sugar) + ' g</strong></div>' +
                        '<div class="macro-pill"><small>Sodium</small><br><strong>' + esc(d.sodium) + ' mg</strong></div>' +
                    '</div>' +
                    '<div><strong>Feedback:</strong> ' + esc(d.feedback) + ' <button type="button" class="chip" style="margin-left:8px;" onclick="openTab(\'meal-history\')">View Meal History</button></div>';

                const emptyRow = document.getElementById('emptyRow');
                if (emptyRow) emptyRow.remove();

                historyBody.insertAdjacentHTML('afterbegin',
                    '<tr>' +
                        '<td><strong>' + esc(d.meal_description) + '</strong></td>' +
                        '<td>#' + esc(d.user_id) + '</td>' +
                        '<td><span class="badge-kcal">' + esc(d.calories) + ' kcal</span></td>' +
                        '<td><span class="badge-sugar">' + esc(d.sugar) + ' g</span></td>' +
                        '<td>' + esc(d.sodium) + ' mg</td>' +
                        '<td>' + esc(d.feedback) + '</td>' +
                    '</tr>'
                );

                refreshStats(d.calories, d.sugar, d.sodium);
                mealInput.value = '';
            } catch (err) {
                resultBox.style.display = 'block';
                resultBox.className = 'result-box is-error';
                resultBox.innerHTML = '<strong>Request Failed:</strong> ' + esc(err.message);
            }
        });
    </script>
</body>
</html>