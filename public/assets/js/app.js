
function editSchool(s) {
  document.getElementById('school-id').value = s.school_id;
  document.getElementById('school-name').value = s.name;
  document.getElementById('school-location').value = s.location;
  document.getElementById('school-email').value = s.contact_email;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function editEvent(e) {
  document.getElementById('event-id').value = e.event_id;
  document.getElementById('event-title').value = e.title;
  document.getElementById('event-school').value = e.school_id;
  document.getElementById('event-date').value = e.event_date;
  document.getElementById('event-venue').value = e.venue;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Fetch-based live event search
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('event-search');

  if (!input) return;

  const table = document.querySelector('.table-wrap table');
  const tbody = table?.querySelector('tbody');

  if (!table || !tbody) return;

  let timer;

  // Identify whether the current user is viewing the admin table.
  const adminView =
    table.querySelector('thead th:last-child')?.textContent.trim() === 'Actions';

  // Keep a copy of the original admin action cell.
  const originalRow = tbody.querySelector('tr');
  const actionTemplate = adminView && originalRow
    ? originalRow.lastElementChild.cloneNode(true)
    : null;

  function createCell(value) {
    const cell = document.createElement('td');
    cell.textContent = value ?? '';
    return cell;
  }

  function displayEvents(events) {
    tbody.replaceChildren();

    if (events.length === 0) {
      const row = document.createElement('tr');
      const cell = document.createElement('td');

      cell.colSpan = adminView ? 6 : 5;
      cell.textContent = 'No events found.';

      row.appendChild(cell);
      tbody.appendChild(row);
      return;
    }

    events.forEach(event => {
      const row = document.createElement('tr');

      row.appendChild(createCell(event.title));
      row.appendChild(createCell(event.school_name));
      row.appendChild(createCell(event.event_date));
      row.appendChild(createCell(event.venue));
      row.appendChild(createCell(event.registration_count));

      if (adminView && actionTemplate) {
        const actionCell = actionTemplate.cloneNode(true);

        // Update the Edit button with the current event.
        const editButton = actionCell.querySelector('button[type="button"]');

        if (editButton) {
          editButton.onclick = () => editEvent(event);
        }

        // Update the Delete form with the current event ID.
        const deleteId = actionCell.querySelector('input[name="id"]');

        if (deleteId) {
          deleteId.value = event.event_id;
        }

        row.appendChild(actionCell);
      }

      tbody.appendChild(row);
    });
  }

  input.addEventListener('input', () => {
    clearTimeout(timer);

    timer = setTimeout(async () => {
      try {
        const url = new URL('index.php', window.location.href);

        url.searchParams.set('page', 'api-events');
        url.searchParams.set('q', input.value);

        const response = await fetch(url, {
          headers: {
            'Accept': 'application/json'
          }
        });

        if (!response.ok) {
          throw new Error('Could not load events.');
        }

        const result = await response.json();

        if (!result.success || !Array.isArray(result.data)) {
          throw new Error('Invalid event data received.');
        }

        displayEvents(result.data);

      } catch (error) {
        console.error('Live search failed:', error);
      }
    }, 300);
  });
});
