<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8" />
  <title>Gestione Orario - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <style>
    html, body {
      margin: 0; padding: 0; height: 100vh; width: 100vw; box-sizing: border-box; overflow: hidden;
    }
    *, *::before, *::after { box-sizing: inherit; }
    body { display: flex; flex-direction: column; }

    table {
      width: 100vw;
      border-collapse: collapse;
      table-layout: fixed;
      flex-shrink: 0;
    }
    thead {
      background-color: #bfdbfe;
    }
    th, td {
      border: 1px solid #ccc;
      text-align: center;
      vertical-align: middle;
      padding: 0;
      overflow: hidden;
      box-sizing: border-box;
    }
    tbody tr td, tbody tr th {
      padding: 0;
    }
    textarea {
      width: 100%;
      height: 100%;
      resize: none;
      padding: 0.25rem;
      font-size: 0.875rem;
      text-align: center;
      border: none;
      background-color: transparent;
      box-sizing: border-box;
    }
    .day-cell-content {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100%;
      padding: 0.5rem;
      background-color: #bfdbfe;
      position: relative;
      box-sizing: border-box;
    }
    .day-cell-content input[type="text"],
    .day-cell-content input[type="date"] {
      margin-bottom: 0.5rem;
      width: 100%;
      text-align: center;
      font-weight: 600;
      font-size: 1rem;
      padding: 0.25rem;
      border: 1px solid #ccc;
      border-radius: 0.25rem;
      background: white;
      box-sizing: border-box;
    }
    .close-btn {
      position: absolute;
      bottom: 0.5rem;
      left: 0.5rem;
      font-size: 1.5rem;
      font-weight: bold;
      text-decoration: none;
      color: #1f2937;
      padding: 0.2rem 0.4rem;
      border-radius: 0.25rem;
      user-select: none;
    }
    .close-btn:hover {
      background-color: #e5e7eb;
    }
  </style>
</head>
<body>

  <table id="scheduleTable">
    <thead>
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
        <tr>
          @if ($index === 0)
            <td rowspan="6" style="padding: 0;">
              <div class="day-cell-content">
                <div class="space-y-2" style="width: 100%;">
                  <input type="text" id="day" placeholder="Lunedì" value="{{ $day }}" />
                  <input type="date" id="date" value="{{ $date }}" />
                </div>
                <a href="/dashboard" class="close-btn" title="Torna alla Dashboard">×</a>
              </div>
            </td>
          @endif
          <td class="bg-gray-100 font-medium">{{ $orario }}</td>
          @foreach ($aule as $colIndex => $aula)
            <td>
              @php
                $val = $entries[$day][$orario][$aula][0]->contenuto ?? '';
              @endphp
              <textarea
                data-row="{{ $index }}"
                data-col="{{ $colIndex }}"
                class="editable-cell"
              >{{ $val }}</textarea>
            </td>
          @endforeach
        </tr>
      @endforeach
    </tbody>
  </table>

<script>
  const csrfToken = '{{ csrf_token() }}';

  function adjustRowHeights() {
    const table = document.getElementById('scheduleTable');
    const thead = table.querySelector('thead');
    const tbody = table.querySelector('tbody');
    const totalHeight = window.innerHeight;
    const theadHeight = thead.offsetHeight;
    const availableHeight = totalHeight - theadHeight;

    // 6 rows in tbody
    const rowHeight = availableHeight / 6;

    tbody.querySelectorAll('tr').forEach(tr => {
      tr.style.height = `${rowHeight}px`;
      tr.style.maxHeight = `${rowHeight}px`;
      tr.style.minHeight = `${rowHeight}px`;
    });

    table.style.height = `${totalHeight}px`;
  }

  window.addEventListener('load', () => {
    adjustRowHeights();

    document.querySelectorAll('.editable-cell').forEach(textarea => {
      textarea.addEventListener('input', function() {
        const row = this.dataset.row;
        const col = this.dataset.col;
        const value = this.value;

        fetch('/admin/schedule/update-cell', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ row, col, value })
        }).then(res => {
          if (!res.ok) console.error('Errore salvataggio cella');
        }).catch(console.error);
      });
    });

    const dayInput = document.getElementById('day');
    const dateInput = document.getElementById('date');

    function saveDayDate() {
      fetch('/admin/schedule/update-day-date', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          day: dayInput.value,
          date: dateInput.value
        })
      }).then(res => {
        if (!res.ok) console.error('Errore salvataggio giorno/data');
      }).catch(console.error);
    }

    dayInput.addEventListener('change', saveDayDate);
    dateInput.addEventListener('change', saveDayDate);
  });

  window.addEventListener('resize', adjustRowHeights);
</script>

</body>
</html>