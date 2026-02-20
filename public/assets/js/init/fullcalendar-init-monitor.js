document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        timeZone: 'Asia/Jakarta',
        initialView: 'dayGridMonth',
        aspectRatio: 1.5,
        height: "auto",
        selectable: true,
        editable: true,
        dayMaxEventRows: true,     // enable "more" link
        dayMaxEvents: 3,
        headerToolbar: {
            left: 'prev,next', // Custom previous and next buttons
            center: 'title', // Display title in the center
            right: 'dayGridMonth', // View buttons
        },
        // Fetch events dynamically
        events: function (fetchInfo, successCallback, failureCallback) {
            $.ajax({
                url: '/api/timesheet/events',
                method: 'GET',
                data: {
                    start_date: fetchInfo.startStr,
                    end_date: fetchInfo.endStr
                },
                dataType: 'json',
                success: function (data) {
                    successCallback(data);
                },
                error: function () {
                    failureCallback();
                    alert('There was an error while fetching events!');
                }
            });
        },
        eventClick: function (info) {
            info.jsEvent.preventDefault();

            // Fill modal fields from event data
            document.getElementById("modalEventTask").textContent = info.event.extendedProps.batch || "-";
            document.getElementById("modalEventEmployeeName").textContent = info.event.extendedProps.employee_name || "-";
            document.getElementById("modalEventLocation").textContent = info.event.extendedProps.location || "-";
            document.getElementById("modalEventFrom").textContent = info.event.extendedProps.start_time || "-";
            document.getElementById("modalEventTo").textContent = info.event.extendedProps.end_time || "-";
            document.getElementById("modalEventDesc").textContent = info.event.extendedProps.description || "-";

            // Show modal (Bootstrap 4)
            $('#eventModal').modal('show');
        },
        // Modern way to customize event rendering
        eventDidMount: function (info) {
            let batch = info.event.title || 'Unknown';
            let date = info.event.startStr;

            // keep background transparent
            info.el.style.backgroundColor = 'transparent';
            info.el.style.border = 'none';
            info.el.style.boxShadow = 'none';
            info.el.style.cursor = 'pointer';

            // Custom inner HTML with ellipsis container
            info.el.innerHTML = `
                <div class="event-container" data-batch="${batch}" data-date="${date}">
                    <div class="event-title-ellipsis">${info.event.title}</div>
                </div>
            `;
        }
    });

    calendar.render();
});
