<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8" />
  <title>Orario Utente</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <style>
    html, body {
      margin: 0;
      padding: 0;
      height: 100vh;
      width: 100vw;
      box-sizing: border-box;
    }

    *, *::before, *::after {
      box-sizing: inherit;
    }

    table {
      width: 100%;
      height: 100%;
      border-collapse: collapse;
      table-layout: fixed; /* fissa la larghezza delle celle */
    }

    th, td {
      border: 1px solid #ccc;
      padding: 0;
      vertical-align: middle;
    }

    .dynamic-row {
      height: auto;
    }

    .day-col {
      background-color: #bfdbfe;
      font-weight: bold;
      padding: 0.5rem;
      position: relative;
      vertical-align: middle;
    }

    .day-cell {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100%;
      text-align: center;
    }

    .close-btn {
      position: absolute;
      bottom: 0.5rem;
      left: 0.5rem;
      font-size: 1.25rem;
      font-weight: bold;
      text-decoration: none;
      color: #1f2937;
      padding: 0.2rem 0.4rem;
      border-radius: 0.25rem;
    }

    .close-btn:hover {
      background-color: #2b2b2b;
      color: white;
    }

    /* Celle con contenuto scrollabile */
    .cell-content {
      width: 100%;
      height: 100%;
      overflow-y: auto;       /* scroll verticale se necessario */
      overflow-x: hidden;     /* no scroll orizzontale, testo va a capo */
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 0;
      margin: 0;
    }

    /* Inner content con gestione a capo e invii */
    .inner-content {
      padding: 0.25rem;
      text-align: center;
      white-space: pre-wrap;       /* RISPETTA invii e va a capo */
      word-wrap: break-word;        /* se parola troppo lunga va a capo */
      overflow-wrap: break-word;    /* compatibilità estesa */
      line-height: 1.2;
      max-width: 100%;
    }
  </style>
</head>
<body>
  <table id="schedule-table">
    <thead class="bg-blue-200">
      <tr>
        <th class="w-48">Giorno e Data</th>
        <th class="w-32">Orario</th>
        @foreach ($aule as $aula)
          <th>{{ $aula }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @foreach ($orari as $index => $orario)
        <tr class="dynamic-row" style="height:auto;">
          @if ($index === 0)
            <td rowspan="{{ count($orari) }}" class="day-col">
              <div class="day-cell">
                <div>{{ $day }}</div>
                <div>{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</div>
              </div>
              <a href="/dashboard" class="close-btn" title="Torna alla Dashboard">×</a>
            </td>
          @endif

          <td class="bg-gray-100 font-medium">{{ $orario }}</td>

          @foreach ($aule as $colIndex => $aula)
            <td>
              <div class="cell-content">
                <div class="inner-content">
                  {{ $celle[$index][$colIndex] ?? '' }}
                </div>
              </div>
            </td>
          @endforeach
        </tr>
      @endforeach
    </tbody>
  </table>

  <script>
    window.addEventListener('load', () => {
      const table = document.getElementById('schedule-table');
      const thead = table.querySelector('thead');
      const tbody = table.querySelector('tbody');
      const rows = tbody.querySelectorAll('tr');

      const availableHeight = window.innerHeight - thead.offsetHeight;
      const rowHeight = Math.floor(availableHeight / rows.length);

      rows.forEach(row => {
        row.style.height = rowHeight + 'px';
      });
    });
  </script>
</body>
</html>