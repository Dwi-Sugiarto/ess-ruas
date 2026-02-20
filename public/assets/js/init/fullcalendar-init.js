$(document).ready(function () {
    var today = new Date($.now());
    var yearput = $('#yearSel').val() || today.getFullYear();
    var monthput = $('#monthSel').val() || (today.getMonth() + 1);

    // Calculate minDate = 26th of previous month
    const selectedDate = new Date(yearput, monthput - 1); // JS months are 0-indexed
    const minDate = new Date(selectedDate);
    minDate.setMonth(minDate.getMonth() - 1);
    minDate.setDate(26);

    // Calculate maxDate = 25th of current/selected month
    const maxDate = new Date(yearput, monthput - 1, 31);

    // Format initial date for FullCalendar
    var initialDate = `${yearput}-${monthput.toString().padStart(2, '0')}-01`;

    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        timeZone: 'Asia/Jakarta', // Set Jakarta time zone
        initialView: 'dayGridMonth', // Default view
        initialDate: initialDate, // Set the starting date dynamically
        aspectRatio: 1.5,
        expandRows: true, // Ensures rows take up the full height
        height: "auto", // Adjust height dynamically
        selectable: true, // Enable selecting multiple dates
        selectMirror: true, // Show a visual indication of the selection
        editable: true, // Enable drag-and-drop
        headerToolbar: {
            left: 'prev,next', // Custom previous and next buttons
            center: 'title', // Display title in the center
            right: 'dayGridMonth,timeGridWeek,timeGridDay', // View buttons
        },
        customButtons: {
            prev: {
                text: 'Previous',
                click: function () {
                    const currentStart = calendar.view.currentStart;
                    const prevMonthStart = new Date(currentStart.getFullYear(), currentStart.getMonth() - 1, 1);

                    calendar.prev();
                }
            },
            next: {
                text: 'Next',
                click: function () {
                    const currentStart = calendar.view.currentStart;
                    const nextMonthStart = new Date(currentStart.getFullYear(), currentStart.getMonth() + 1, 1);

                    // Disallow navigating beyond the selected/current month
                    if (nextMonthStart <= maxDate) {
                        calendar.next();
                    }
                }
            }
        },
        events: function (fetchInfo, successCallback, failureCallback) {
            $.ajax({
                url: `/api/get-timesheet-events/${yearput}/${monthput}`,
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    // Map the backend data to include extended properties
                    const mappedEvents = data.map(event => ({
                        title: event.title,
                        start: event.start,
                        end: event.end,
                        extendedProps: {
                            ts_id: event.ts_id,
                            year: event.year,
                            month: event.month,
                            time: event.time,
                            ts_date: event.start,
                            description: event.description
                        }
                    }));
                    successCallback(mappedEvents);
                },
                error: function () {
                    // Generic error message for other errors
                    swal({
                        title: "An Error Occurred",
                        text: "Something went wrong. Please refresh your browser.",
                        icon: "error",
                    });
                }
            });
        },
        eventAllow: function (dropInfo, draggedEvent) {
            const startOfMonth = calendar.view.activeStart; // Start of the current month
            const endOfMonth = calendar.view.activeEnd; // End of the current month
            const newDate = dropInfo.start; // The date to which the event is being dragged

            // Allow dragging only within the current month
            return newDate >= startOfMonth && newDate < endOfMonth;
        },
        eventDrop: function (info) {
            const { DateTime } = luxon;

            // Adjust the date to Jakarta timezone and format it as needed
            const jakartaTime = DateTime.fromISO(info.event.start.toISOString(), { zone: "Asia/Jakarta" });

            // Format the new date as YYYY-MM-DD
            const newDate = jakartaTime.toFormat("yyyy-MM-dd");

            // Format the new date as YYYYMMDD for ts_id_date
            const ts_id_date = jakartaTime.toFormat("yyyyMMdd");

            // Retrieve the activity ID and selected task date
            const eventProps = info.event.extendedProps;
            const activityId = eventProps.ts_id; // Activity ID
            const selectedTaskDate = eventProps.ts_date; // Original Task Date (in Y-m-d format)

            // Ensure selectedTaskDate exists and parse it using Luxon
            if (!selectedTaskDate) {
                info.revert();
                swal("Invalid operation: The task date is not defined.", { icon: "error" });
                return;
            }

            const selectedTaskDateTime = DateTime.fromISO(selectedTaskDate, { zone: "Asia/Jakarta" });

            // Check if the months of the selected task date and the new date are different
            if (selectedTaskDateTime.month !== jakartaTime.month || selectedTaskDateTime.year !== jakartaTime.year) {
                // Revert the drag operation
                info.revert();

                // Show the SweetAlert message
                swal("This date cannot be dragged to your desired date. Reason: desired date is in a different month or year.", {
                    icon: "error",
                });
                return;
            }

            // Update the database via an API call
            $.ajax({
                url: '/update-timesheet-date',
                type: 'POST',
                data: {
                    ts_id: activityId,
                    ts_date: newDate,
                    ts_id_date: ts_id_date,
                    _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                },
                success: function (response) {
                    console.log('Timesheet updated successfully:', response);
                },
                error: function (xhr) {
                    // Generic error message for other errors
                    swal({
                        title: "An Error Occurred",
                        text: "Something went wrong. Please refresh your browser.",
                        icon: "error",
                    });
                },
            });
        },
        dateClick: function (info) {
            const clickedDate = new Date(info.dateStr);
            const formattedDate = formatDate(clickedDate);

            // current date (tanpa jam)
            const currentDate = new Date();
            currentDate.setHours(0, 0, 0, 0);

            // disable if clicked date > current date + 1
            const tomorrowDate = new Date(currentDate);
            tomorrowDate.setDate(tomorrowDate.getDate() + 1);
            
            if (clickedDate > tomorrowDate) {
                return;
            }

            const clickedDateObj = new Date(info.dateStr);
            if (clickedDateObj < minDate || clickedDateObj > maxDate) {
                return;
            }

            const isPrevMonth =
                clickedDateObj.getMonth() === minDate.getMonth() &&
                clickedDateObj.getFullYear() === minDate.getFullYear();

            if (isPrevMonth && clickedDateObj.getDate() < 26) {
                return;
            }

            const leaveClickedDate = clickedDate.toLocaleDateString('en-US', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
            });

            if (disabledDates.includes(leaveClickedDate)) {
                swal("This date is part of your leave request and cannot be selected.", {
                    icon: "error",
                });
                return;
            }

            const currentMonth = calendar.getDate().getMonth();
            const currentYear = calendar.getDate().getFullYear();

            if (
                clickedDate.getMonth() !== currentMonth ||
                clickedDate.getFullYear() !== currentYear
            ) {
                return;
            }

            const isWeekend = clickedDate.getDay() === 0 || clickedDate.getDay() === 6;

            if ((holidays[info.dateStr]?.holiday === true) || isWeekend) {
                $('#redModal').modal('show');
                $('#clickedDateRed').val(info.dateStr);
                $('#selected-date-display-red').text(formattedDate);
            } else {
                $('#myModal').modal('show');
                $('#clickedDate').val(info.dateStr);
                $('#selected-date-display').text(formattedDate);
            }
        },

        dayCellDidMount: function (info) {
            const { DateTime } = luxon;
            const jakartaTime = DateTime.fromISO(info.date.toISOString(), { zone: "Asia/Jakarta" });
            const date = jakartaTime.toFormat("yyyy-MM-dd"); // Format date as YYYY-MM-DD
            const isWeekend = jakartaTime.weekday === 6 || jakartaTime.weekday === 7; // Saturday = 6, Sunday = 7
            if (
                (info.date < minDate) || (info.date > maxDate) ||
                (info.date.getMonth() === minDate.getMonth() &&
                    info.date.getFullYear() === minDate.getFullYear() &&
                    info.date.getDate() < 26)
            ) {
                info.el.style.backgroundColor = "#f0f0f0";
                info.el.style.pointerEvents = "none";
                info.el.style.opacity = 0.6;
            }
            // Check if the date is a leave date
            const formattedDate = jakartaTime.toFormat("MM/dd/yyyy"); // Adjust format to match `disabledDates`
            if (disabledDates.includes(formattedDate)) {
                // Create a leave indicator (icon only)
                const leaveIcon = document.createElement('i');
                leaveIcon.className = 'fas fa-plane-departure'; // Font Awesome class
                leaveIcon.style.color = 'grey';
                leaveIcon.style.fontSize = '12px';
                leaveIcon.style.position = 'absolute';
                leaveIcon.style.top = '2px';
                leaveIcon.style.left = '2px';

                info.el.style.position = 'relative'; // Ensure positioning works
                info.el.appendChild(leaveIcon);
            }

            // Check if the date is a holiday or weekend
            if ((holidays[date] && holidays[date].holiday === true) || isWeekend) {
                const holidaySummary = holidays[date]?.summary[0] || (isWeekend ? '' : 'Holiday');

                // Create a holiday/weekend indicator
                const holidayDiv = document.createElement('div');
                holidayDiv.textContent = holidaySummary;
                holidayDiv.style.color = 'red';
                holidayDiv.style.fontSize = '10px';
                holidayDiv.style.fontWeight = 'bold';
                holidayDiv.style.position = 'absolute';
                holidayDiv.style.top = '2px';
                holidayDiv.style.left = '2px';

                // Append the holiday/weekend indicator to the day cell
                info.el.style.position = 'relative'; // Ensure positioning works
                info.el.style.color = 'red'; // Change the date number color
                info.el.appendChild(holidayDiv);
            }
        },
        eventClick: function (info) {
            const eventProps = info.event.extendedProps;
            const activityId = eventProps.ts_id;
            const year = eventProps.year;
            const month = eventProps.month;
            const eventDate = info.event.start.toISOString().split('T')[0];

            if (!activityId) {
                console.error('Activity ID (ts_id) is missing from the event.');
                return;
            }

            // Open the updateModal
            $('#updateModal').modal('show');

            // Construct the API URL
            const apiUrl = `/get-data/${year}/${month}/${activityId}`;

            // Fetch the data for the clicked event and populate the modal
            $.ajax({
                url: apiUrl,
                type: 'GET',
                success: function (response) {
                    fetchLocationProjectUpdate(response.ts_task_id, response.ts_location);
                    $('#updateModal').find('#update_task').val(response.ts_task_id);
                    $('#updateModal').find('#update_location').val(response.ts_location);
                    $('#updateModal').find('#update_activity').val(response.ts_activity);
                    $('#updateModal').find('#update_from').val(response.ts_from_time);
                    $('#updateModal').find('#update_to').val(response.ts_to_time);
                    $('#updateModal').find('#ts_type').val(response.ts_type);
                    $('#entry-date-update').text(new Date(eventDate).toLocaleDateString('en-US', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    }));
                },
                error: function () {
                    // Generic error message for other errors
                    swal({
                        title: "An Error Occurred",
                        text: "Something went wrong. Please refresh your browser.",
                        icon: "error",
                    });
                }
            });

            // Pass event ID to the save button for updates
            $('#update-entry').data('id', activityId);
            $('#deleteBtn').data('id', activityId);
        },
        eventContent: function (arg) {
            let title = arg.event.title || '';
            let time = arg.event.extendedProps.time || '';
            let description = arg.event.extendedProps.description || '';

            // Handle invalid time (e.g., '-')
            if (time.includes('- -')) {
                time = '-';
            }

            // Predefined colors that are not too bright and work well with white text
            const colors = ['#2980b9', '#CC9900'];

            // Generate a random color based on the event start date
            const randomColor = colors[new Date(arg.event.start).getDate() % colors.length];

            return {
                html: `
                    <div class="event-container" style="background-color: ${randomColor};">
                        <div class="event-title"><strong>${title}</strong></div>
                        <div class="event-time">
                            <i class="fa fa-clock"></i> ${time}
                        </div>
                        <div class="event-description">
                            <i class="fa fa-info-circle"></i> ${description}
                        </div>
                    </div>
                `,
            };
        }
    });

    calendar.render();

    // Helper function to format date as d-M-Y
    function formatDate(date) {
        const options = { day: '2-digit', month: 'short', year: 'numeric' };
        return new Intl.DateTimeFormat('en-US', options).format(date);
    }


    $('#update-entry').click(function (e) {
        e.preventDefault();
        var activityId = $(this).data('id'); // Retrieve the activityId from the data attribute

        // Serialize the form data
        var updateData = $('#update-form').serialize();

        $.ajax({
            type: 'POST',
            url: '/update-entries/' + activityId,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}', // Optional: Laravel doesn’t require CSRF for GET
            },
            data: updateData,
            success: function (response) {
                // Reset the update form
                $('#update-form')[0].reset();
                $('#updateModal').modal('hide'); // Close the modal
                swal("Success! Saved successfully!", {
                    icon: "success",
                });
                fetchLocationProjectUpdate(1, "HO");

                // Refetch events for the calendar to update
                calendar.refetchEvents();
            },
            error: function (response, jqXHR, textStatus, errorThrown) {
                console.error(response);
                // Generic error message for other errors
                swal({
                    title: "An Error Occurred",
                    text: "Something went wrong. Please refresh your browser.",
                    icon: "error",
                });
            }
        });
    });

    function fetchLocationProjectUpdate(selectedValue, secondValue) {
        if (selectedValue) {  // Check if selectedValue is not empty
            $.ajax({
                url: '/getLocationProject/' + selectedValue,
                method: 'GET',
                success: function (response) {
                    var selectLocation = $('#update_location'); // Get the <select> element

                    // Clear existing options
                    selectLocation.empty();

                    // Populate the <select> element with options from the response
                    $.each(response, function (index, location) {
                        var option = $('<option>', {
                            value: location.location_code,
                            text: location.description
                        });

                        if (location.location_code === secondValue) {
                            option.attr('selected', 'selected');
                        }

                        selectLocation.append(option);
                    });

                    var taskSelect = $('#update_task');
                    var locationSelect = $('#update_location'); // Store the location element
                    var ts_type = $('#ts_type').val();
                    var userAllowed = $('#usersAllowed').val();

                    function updateLocation(selectedTask) {
                        var roles = [];

                        $.ajax({
                            url: '/retrieveRolesHO',
                            type: 'GET',
                            success: function (response) {
                                roles = response;

                                if (selectedTask === "StandbyLK" || selectedTask === "StandbyLN" || selectedTask === "HO") {
                                    $('#updateLocationSelect').css('display', 'block');
                                    locationSelect.val(selectedTask.substr(-2));
                                    locationSelect.prop('readonly', true);
                                    $('#update_activity').prop('readonly', false);
                                    if (ts_type) {
                                        if (roles.includes(userAllowed)) {
                                            // User is allowed
                                            $('#update_from, #update_to').prop('readonly', false);
                                            $('#deleteBtn').css('display', 'block');
                                            taskSelect.prop('readonly', false);
                                            taskSelect.css('pointer-events', 'auto');
                                        } else {
                                            // User is not allowed
                                            $('#update_from, #update_to').prop('readonly', true);
                                            $('#deleteBtn').css('display', 'none');
                                            taskSelect.prop('readonly', true);
                                            taskSelect.css('pointer-events', 'none');
                                        }
                                    } else {
                                        $('#update_from, #update_to').prop('readonly', false);
                                        $('#deleteBtn').css('display', 'block');
                                        taskSelect.prop('readonly', false);
                                        taskSelect.css('pointer-events', 'auto');
                                    }
                                    locationSelect.css('pointer-events', 'none');
                                } else if (selectedTask === "Other" || selectedTask === "Sick") {
                                    $('#updateLocationSelect').css('display', 'none');
                                    $('#update_activity, #update_from, #update_to').val("-");
                                    $('#update_activity, #update_from, #update_to').prop('readonly', true);
                                    locationSelect.prop('readonly', true);
                                    locationSelect.css('pointer-events', 'none');
                                    taskSelect.prop('readonly', false);
                                    taskSelect.css('pointer-events', 'auto');
                                } else {
                                    $('#updateLocationSelect').css('display', 'block');
                                    $('#update_activity, #update_from, #update_to').prop('readonly', false);
                                    locationSelect.prop('readonly', false);
                                    locationSelect.css('pointer-events', 'auto');
                                    taskSelect.prop('readonly', false);
                                    taskSelect.css('pointer-events', 'auto');
                                }
                            },
                            error: function (response) {
                                console.log(response);
                            }
                        });
                    }

                    taskSelect.on('change', function () {
                        var selectedTask = taskSelect.val();
                        updateLocation(selectedTask);
                    });

                    // Initialize based on the initial selected value
                    var initialSelectedTask = taskSelect.val();
                    updateLocation(initialSelectedTask);
                },
                error: function (xhr) {
                    // Handle error
                    // Generic error message for other errors
                    swal({
                        title: "An Error Occurred",
                        text: "Something went wrong. Please refresh your browser.",
                        icon: "error",
                    });
                }
            });
        }
    }

    function fetchLocationProjectRed(selectedValue) {
        if (selectedValue) {  // Check if selectedValue is not empty
            $.ajax({
                url: '/getLocationProject/' + selectedValue,
                method: 'GET',
                success: function (response) {
                    var selectLocation = $('#location-red'); // Get the <select> element

                    // Clear existing options
                    selectLocation.empty();

                    // Populate the <select> element with options from the response
                    $.each(response, function (index, location) {
                        selectLocation.append($('<option>', {
                            value: location.location_code,
                            text: location.description
                        }));
                    });

                    var taskSelect = $('#task-red');
                    var locationSelect = $('#location-red'); // Store the location element

                    function updateLocation(selectedTask) {
                        if (selectedTask === "StandbyLK" || selectedTask === "StandbyLN" || selectedTask === "HO") {
                            $('#locationContainerRed').css('display', 'block');
                            locationSelect.val(selectedTask.substr(-2));
                            locationSelect.prop('readonly', true);
                            $('#activity, #start-time, #end-time').prop('readonly', false);
                            locationSelect.css('pointer-events', 'none');
                        } else if (selectedTask === "Other" || selectedTask === "Sick") {
                            $('#locationContainerRed').css('display', 'none');
                            $('#activity, #start-time, #end-time').val("-");
                            $('#activity, #start-time, #end-time').prop('readonly', true);
                            locationSelect.prop('readonly', true);
                            locationSelect.css('pointer-events', 'none');
                        } else {
                            $('#locationContainerRed').css('display', 'block');
                            $('#activity, #start-time, #end-time').prop('readonly', false);
                            locationSelect.prop('readonly', false);
                            locationSelect.css('pointer-events', 'auto');
                        }
                    }

                    taskSelect.on('change', function () {
                        var selectedTask = taskSelect.val();
                        updateLocation(selectedTask);
                    });

                    // Initialize based on the initial selected value
                    var initialSelectedTask = taskSelect.val();
                    updateLocation(initialSelectedTask);
                },
                error: function (xhr) {
                    // Handle error
                    console.log(xhr.responseText);
                    // Generic error message for other errors
                    swal({
                        title: "An Error Occurred",
                        text: "Something went wrong. Please refresh your browser.",
                        icon: "error",
                    });
                }
            });
        }
    }

    function fetchLocationProject(selectedValue) {
        if (selectedValue) {  // Check if selectedValue is not empty
            $.ajax({
                url: '/getLocationProject/' + selectedValue,
                method: 'GET',
                success: function (response) {
                    var selectLocation = $('#location'); // Get the <select> element

                    // Clear existing options
                    selectLocation.empty();

                    // Populate the <select> element with options from the response
                    $.each(response, function (index, location) {
                        selectLocation.append($('<option>', {
                            value: location.location_code,
                            text: location.description
                        }));
                    });

                    var taskSelect = $('#task');
                    var locationSelect = $('#location'); // Store the location element

                    function updateLocation(selectedTask) {
                        if (selectedTask === "StandbyLK" || selectedTask === "StandbyLN" || selectedTask === "HO") {
                            $('#locationContainer').css('display', 'block');
                            locationSelect.val(selectedTask.substr(-2));
                            locationSelect.prop('readonly', true);
                            $('#activity, #start-time, #end-time').prop('readonly', false);
                            locationSelect.css('pointer-events', 'none');
                        } else if (selectedTask === "Other" || selectedTask === "Sick") {
                            $('#locationContainer').css('display', 'none');
                            $('#activity, #start-time, #end-time').val("-");
                            $('#activity, #start-time, #end-time').prop('readonly', true);
                            locationSelect.prop('readonly', true);
                            locationSelect.css('pointer-events', 'none');
                        } else {
                            $('#locationContainer').css('display', 'block');
                            $('#activity, #start-time, #end-time').prop('readonly', false);
                            locationSelect.prop('readonly', false);
                            locationSelect.css('pointer-events', 'auto');
                        }
                    }

                    taskSelect.on('change', function () {
                        var selectedTask = taskSelect.val();
                        updateLocation(selectedTask);
                    });

                    // Initialize based on the initial selected value
                    var initialSelectedTask = taskSelect.val();
                    updateLocation(initialSelectedTask);
                },
                error: function (xhr) {
                    // Handle error
                    console.log(xhr.responseText);
                    // Generic error message for other errors
                    swal({
                        title: "An Error Occurred",
                        text: "Something went wrong. Please refresh your browser.",
                        icon: "error",
                    });
                }
            });
        }
    }

    $('#update_task').on('change', function () {
        var selectedValue = $(this).val();
        fetchLocationProjectUpdate(selectedValue, "HO");
    });
    $('#task-red').on('change', function () {
        var selectedValue = $(this).val();
        fetchLocationProjectRed(selectedValue);
    });
    $('#task').on('change', function () {
        var selectedValue = $(this).val();
        fetchLocationProject(selectedValue);
    });


    $(document).on('click', '.selectFile', function () {
        var fileID = $(this).data('fileid');
        var loadingIndicator = $('#loadingIndicator' + fileID);
        var selectFile = $('#selectFile' + fileID);

        var fileName = $(this).siblings('.file-info').text();
        $('#sp-label').text(fileName);
        $('#selectedFileUploaded').val(fileName); // Update the label of the file input
        $('#surat_penugasan').prop('files', null); // Clear previously selected files
        $('#surat_penugasan').removeClass('validate-red');

        // Show loading indicator for the selected row
        loadingIndicator.show();
        selectFile.hide();

        // Simulate a delay before showing/hiding elements
        setTimeout(function () {
            loadingIndicator.hide();
            $('#filesUploaded').hide(); // Hide all file containers
            $('#uploadFile').show();
            $('#fields-red').show();
            $('#flexCheckDefault').prop('checked', false);
            selectFile.show(); // Show the upload file section
        }, 1500); // Adjust the delay time (in milliseconds) as needed
    });

    $('#flexCheckDefault').change(function () {
        if ($(this).is(':checked')) {
            $('#filesUploaded').show();
            $('#uploadFile').hide();
            $('#fields-red').hide();
        } else {
            $('#filesUploaded').hide();
            $('#uploadFile').show();
            $('#fields-red').show();
        }
    });

    $('#location, #task').change(function () {
        var selectedLocation = $('#location').val();
        var selectedTask = $('#task').val();
        var fileInput = $('#surat_penugasan_wfh');
        var selectedDate = $('#clickedDate').val();

        if (selectedTask === "Sick") {
            // Extract year and month from selectedDate
            var [year, month] = selectedDate.split('-');

            // Make an AJAX request to fetch sick days count
            $.ajax({
                url: '/fetch-sick-days',
                type: 'GET',
                data: { month: month, year: year },
                success: function (response) {
                    var countSickDays = response.count;

                    // Check conditions for showing or hiding file input
                    if (selectedLocation === "WFH" || (selectedTask === "Sick" && countSickDays >= 3)) {
                        fileInput.addClass('validate');
                        // $('#fileInputIfexistWfh').show();
                    } else {
                        fileInput.removeClass('validate');
                        // $('#fileInputIfexistWfh').hide();
                    }
                },
                error: function () {
                    console.error('Failed to fetch sick days count.');
                    // Generic error message for other errors
                    swal({
                        title: "An Error Occurred",
                        text: "Something went wrong. Please refresh your browser.",
                        icon: "error",
                    });
                }
            });
        } else {
            // Handle WFH logic if needed
            // if (selectedLocation === "WFH") {
            //     fileInput.addClass('validate');
            //     $('#fileInputIfexistWfh').show();
            // } else {
            //     fileInput.removeClass('validate');
            //     $('#fileInputIfexistWfh').hide();
            // }
        }
    });

    $(document).on('click', '.selectFileWfh', function () {
        var fileID = $(this).data('fileid');
        var loadingIndicator = $('#loadingIndicatorWfh' + fileID);
        var selectFile = $('#selectFileWfh' + fileID);

        var fileName = $(this).siblings('.file-infoWfh').text();
        $('#sp-label-wfh').text(fileName);
        $('#selectedFileUploadedWfh').val(fileName); // Update the label of the file input
        $('#surat_penugasan_wfh').prop('files', null); // Clear previously selected files
        $('#surat_penugasan_wfh').removeClass('validate');

        // Show loading indicator for the selected row
        loadingIndicator.show();
        selectFile.hide();

        // Simulate a delay before showing/hiding elements
        setTimeout(function () {
            loadingIndicator.hide();
            $('#filesUploadedWfh').hide(); // Hide all file containers
            $('#uploadFileWfh').show();
            $('#fields').show();
            $('#flexCheckWfh').prop('checked', false);
            selectFile.show(); // Show the upload file section
        }, 1500); // Adjust the delay time (in milliseconds) as needed
    });

    $('#flexCheckWfh').change(function () {
        if ($(this).is(':checked')) {
            $('#filesUploadedWfh').show();
            $('#uploadFileWfh').hide();
            $('#fields').hide();
        } else {
            $('#filesUploadedWfh').hide();
            $('#uploadFileWfh').show();
            $('#fields').show();
        }
    });


    $('#save-entry').click(function (e) {
        e.preventDefault();

        var isValid = true;

        // Check if any field with the class "validate" is empty
        $('.validate').each(function () {
            if ($(this).val() === '') {
                isValid = false;
                $(this).addClass('is-invalid'); // Add "is-invalid" class to highlight the field
            } else {
                $(this).removeClass('is-invalid'); // Remove "is-invalid" class if the field is filled
            }
        });

        if (isValid) {
            // Create a FormData object to send the form data including the file
            var formData = new FormData($('#entry-form')[0]);
            var fileInput = $('#surat_penugasan_wfh');
            // Send an AJAX request to the entries.store route
            $.ajax({
                type: 'POST',
                url: '/entries',
                data: formData,
                dataType: 'json',
                contentType: false, // Set contentType to false, as we are sending FormData
                processData: false, // Set processData to false, as we are sending FormData
                success: function (response) {
                    calendar.refetchEvents();
                    document.getElementById("activity").removeAttribute("readonly");
                    document.getElementById("location").removeAttribute("readonly");
                    document.getElementById("location").readOnly = false;
                    document.getElementById("location").style.pointerEvents = "auto";
                    document.getElementById("start-time").removeAttribute("readonly");
                    document.getElementById("end-time").removeAttribute("readonly");
                    fileInput.removeClass('validate');
                    // $('#fileInputIfexistWfh').hide();

                    $('#entry-form')[0].reset();
                    $('#locationContainer').css('display', 'block');
                    fetchLocationProject(1);
                    $('#sp-label-wfh').text('Choose File');
                    swal("Success! Saved successfully!", {
                        icon: "success",
                    });
                },
                error: function (response, jqXHR, textStatus, errorThrown) {
                    document.getElementById("activity").removeAttribute("readonly");
                    document.getElementById("location").removeAttribute("readonly");
                    document.getElementById("location").readOnly = false;
                    document.getElementById("location").style.pointerEvents = "auto";
                    document.getElementById("start-time").removeAttribute("readonly");
                    document.getElementById("end-time").removeAttribute("readonly");
                    fileInput.removeClass('validate');
                    $('#locationContainer').show();
                    // $('#fileInputIfexistWfh').hide();
                    $('#entry-form')[0].reset();
                    var errorMessage = response.responseJSON.error; // Get the error message from the JSON response
                    // Generic error message for other errors
                    swal({
                        title: "An Error Occurred",
                        text: "Something went wrong. Please refresh your browser.",
                        icon: "error",
                    });
                    // Refetch events for the calendar to update
                    calendar.refetchEvents();
                }
            });
        } else {
            // Show a popup or perform any other action to indicate that there are empty fields
            alert('Please fill in all the required fields.');
        }
    });

    $('#save-entry-red').click(function (e) {
        e.preventDefault();

        var isValid = true;

        // Check if any field with the class "validate" is empty
        $('.validate-red').each(function () {
            if ($(this).val() === '') {
                isValid = false;
                $(this).addClass('is-invalid'); // Add "is-invalid" class to highlight the field
            } else {
                $(this).removeClass('is-invalid'); // Remove "is-invalid" class if the field is filled
            }
        });

        if (isValid) {
            // Create a FormData object to send the form data including the file
            var formData = new FormData($('#entry-form-red')[0]);

            // Send an AJAX request to the entries.store route
            $.ajax({
                type: 'POST',
                url: '/save_entries/holiday',
                data: formData,
                dataType: 'json',
                contentType: false, // Set contentType to false, as we are sending FormData
                processData: false, // Set processData to false, as we are sending FormData
                success: function (response) {
                    calendar.refetchEvents();
                    document.getElementById("activity").removeAttribute("readonly");
                    document.getElementById("location").removeAttribute("readonly");
                    document.getElementById("start-time").removeAttribute("readonly");
                    document.getElementById("end-time").removeAttribute("readonly");
                    $('#entry-form-red')[0].reset();
                    $('#locationContainerRed').css('display', 'block');
                    fetchLocationProjectRed(1);
                    $('.validate-red').removeClass('is-invalid');
                    $('#surat_penugasan').addClass('validate-red');
                    $('#sp-label').text('Choose File');
                    swal("Success! Saved successfully!", {
                        icon: "success",
                    });
                },
                error: function (response, jqXHR, textStatus, errorThrown) {
                    // Refetch events for the calendar to update
                    calendar.refetchEvents();
                    $('#locationContainerRed').css('display', 'block');
                    document.getElementById("activity").removeAttribute("readonly");
                    document.getElementById("location").removeAttribute("readonly");
                    document.getElementById("start-time").removeAttribute("readonly");
                    document.getElementById("end-time").removeAttribute("readonly");
                    $('#entry-form-red')[0].reset();
                    var errorMessage = response.responseJSON.error; // Get the error message from the JSON response
                    // Generic error message for other errors
                    swal({
                        title: "An Error Occurred",
                        text: "Something went wrong. Please refresh your browser.",
                        icon: "error",
                    });
                }
            });
        } else {
            // Show a popup or perform any other action to indicate that there are empty fields
            alert('Please fill in all the required fields.');
        }
    });



    function showDeletedMessage() {
        $('.alert-success-delete-mid').show();
        $('.overlay-mid').show();
        $('.alert-success-delete-mid').text("Task has been deleted!");
        setTimeout(function () {
            $('.alert-success-delete-mid').fadeOut('slow');
            $('.overlay-mid').fadeOut('slow');
        }, 1000);
    }

    $(document).on('click', '.delete-btn', function (event) {
        event.preventDefault();

        var activityId = $(event.target).data('id');
        // SweetAlert confirmation dialog
        swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover this activity!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
            .then((willDelete) => {
                if (willDelete) {
                    deleteActivity(activityId);  // Call the function to delete the activity
                    // Refetch events for the calendar to update
                    calendar.refetchEvents();
                } else {
                    swal("The activity is safe!");
                }
            });
    });

    $(document).on('click', '.delete-btn-update', function (event) {
        event.preventDefault();

        var activityId = $(this).data('id');

        // SweetAlert confirmation dialog
        swal({
            title: "Are you sure?",
            text: "Once deleted, you will not be able to recover this activity!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
            .then((willDelete) => {
                if (willDelete) {
                    deleteActivity(activityId);  // Call the function to delete the activity
                    // Refetch events for the calendar to update
                    calendar.refetchEvents();
                } else {
                    swal("The activity is safe!");
                }
            });
    });


    function deleteActivity(activityId) {
        $.ajax({
            url: '/activities-delete/' + activityId,
            type: 'GET', // Use GET instead of DELETE
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Optional: Laravel doesn’t require CSRF for GET
            },
            success: function (response) {
                calendar.refetchEvents();
                $('#sp-label').text('Choose File');
                swal("Success! Action Executed successfully!", {
                    icon: "success",
                });
            },
            error: function (response, jqXHR, textStatus, errorThrown) {
                // Generic error message for other errors
                swal({
                    title: "An Error Occurred",
                    text: "Something went wrong. Please refresh your browser.",
                    icon: "error",
                });
                console.log(response);
            }
        });
    }

    function deleteAllActivity(activityYear, activityMonth) {
        $.ajax({
            url: '/activities-delete-all/' + activityYear + '/' + activityMonth,
            type: 'GET',  // Changed to GET
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Optional: Laravel doesn’t require CSRF for GET
            },
            success: function (response) {
                if (response.success) {
                    swal("Success! Action Executed successfully!", {
                        icon: "success",
                    });

                    calendar.refetchEvents();
                    $('#sp-label').text('Choose File');
                } else {
                    $('.alert-danger').text("Failed to delete tasks!");
                    $('.alert-danger-delete').show();
                    setTimeout(function () {
                        $('.alert-danger-delete').fadeOut('slow');
                    }, 3000);
                    calendar.refetchEvents();
                }
            },
            error: function (response, jqXHR, textStatus, errorThrown) {
                // Generic error message for other errors
                swal({
                    title: "An Error Occurred",
                    text: "Something went wrong. Please refresh your browser.",
                    icon: "error",
                });
                console.log(response);
                // Refetch events for the calendar to update
                calendar.refetchEvents();
            }
        });
    }

    // Function to navigate between months
    function navigateToMonth(offset) {
        const currentDate = calendar.getDate(); // Get the current date
        const newDate = new Date(currentDate.getFullYear(), currentDate.getMonth() + offset); // Calculate new month

        // Format the year and month
        const year = newDate.getFullYear();
        const month = String(newDate.getMonth() + 1).padStart(2, '0'); // Ensure 2-digit month format

        // Fetch the encrypted link using AJAX
        fetch(`/encrypt-params-timesheet?year=${year}&month=${month}`)
            .then(response => response.json())
            .then(data => {
                if (data.encryptedUrl) {
                    // Redirect to the encrypted URL
                    window.location.href = data.encryptedUrl;
                }
            })
            .catch(error => console.error('Failed to fetch encrypted URL:', error));
    }

    $(document).on('click', '.delete-all', function (event) {
        var activityYear = $(event.target).data('year');
        var activityMonth = $(event.target).data('month');
        swal({
            title: "Delete All Tasks?",
            text: "Once deleted, you will not be able to recover these activities!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
            .then((willDelete) => {
                if (willDelete) {
                    deleteAllActivity(activityYear, activityMonth);
                } else {
                    swal("The activity is safe!");
                }
            });
    });


    $('#multiple-entries').click(function (e) {
        e.preventDefault();

        var isValidMult = true;

        // Check if any field with the class "validate" is empty
        $('.validateMult').each(function () {
            if ($(this).val() === '') {
                isValidMult = false;
                $(this).addClass('is-invalid'); // Add "is-invalid" class to highlight the field
            } else {
                $(this).removeClass('is-invalid'); // Remove "is-invalid" class if the field is filled
            }
        });

        if (isValidMult) {
            // Serialize the form data
            var formData = $('#multiple-entry-form').serialize();
            // Send an AJAX request to the entries.store route
            $.ajax({
                type: 'POST',
                url: '/multiple_entries',
                data: formData,
                success: function (response) {
                    calendar.refetchEvents();
                    document.getElementById("activity").removeAttribute("readonly");
                    document.getElementById("location").removeAttribute("readonly");
                    document.getElementById("start-time").removeAttribute("readonly");
                    document.getElementById("end-time").removeAttribute("readonly");
                    $('#multiple-entry-form')[0].reset();
                    $('#locationContainer').css('display', 'block');
                    fetchLocationProject(1);
                    $(function () {
                        initializeDateRangePicker();
                    });
                    swal("Success! Saved successfully!", {
                        icon: "success",
                    });
                },
                error: function (response, jqXHR, textStatus, errorThrown) {
                    console.log(response);
                    // Generic error message for other errors
                    swal({
                        title: "An Error Occurred",
                        text: "Something went wrong. Please refresh your browser.",
                        icon: "error",
                    });
                }
            });
        } else {
            // Show a popup or perform any other action to indicate that there are empty fields
            alert('Please fill in all the required fields.');
        }
    });

    fetchLocationProjectRed(1);
    fetchLocationProjectUpdate(1, "HO");
    fetchLocationProject(1);
});


function initializeDateRangePicker() {
    var year = $('#yearSel').val();
    var month = $('#monthSel').val();
    var startDate = moment().year(year).month(month - 1).startOf('month');
    var endDate = moment().year(year).month(month - 1).endOf('month');

    $('input[name="daterange"]').daterangepicker({
        "startDate": startDate,
        "endDate": endDate,
        "opens": "right",
        "isInvalidDate": function (date) {
            // Disable Saturdays and Sundays
            return (date.day() === 0 || date.day() === 6);
        },
        "minDate": startDate,
        "maxDate": endDate
    }, function (start, end, label) {
        console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
    });
}

$(function () {
    initializeDateRangePicker();
});

//Sweetalert
$('#copyButton').click(function (e) {
    // Retrieve year and month from data attributes
    const year = this.dataset.year;
    const month = this.dataset.month;

    swal({
        title: "Add Comment",
        text: `Do you want to submit your timesheet for ${month}/${year}?`,
        content: {
            element: "input",
            attributes: {
                placeholder: "Send notes/messages for Reviewer...",
                type: "text",
            },
        },
        buttons: ["Cancel", "Submit"],
    })
        .then((comment) => {
            if (comment !== null) {
                // Send data via AJAX
                $.ajax({
                    url: `/timesheet/entry/submit/${year}/${month}`,
                    method: "POST",
                    data: {
                        comment: comment,
                        _token: $('meta[name="csrf-token"]').attr('content') // Ensure CSRF token is included
                    },
                    success: function (response) {
                        swal("Success!", "Timesheet submitted with your comment.", "success")
                            .then(() => {
                                location.reload(); // Reload the page after clicking "OK"
                            });
                    },
                    error: function (xhr) {
                        let errorMessage = "Failed to submit timesheet.";

                        // Check if the server returned a JSON response with a message
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        swal("Error!", errorMessage, "error");
                    }
                });
            } else {
                swal("Submission cancelled!");
            }
        });
});

$('#cancel-btn').click(function (e) {
    // Retrieve year and month from data attributes
    const year = this.dataset.year;
    const month = this.dataset.month;

    swal({
        title: "Cancel Submission?",
        text: `Do you want to cancel submission of your timesheet for ${month}/${year}?`,
        icon: "warning",
        buttons: true,
    })
        .then((willSubmit) => {
            if (willSubmit) {
                window.location.href = `/timesheet/entry/cancel_submit/${year}/${month}`;
            } else {
                swal("Submission continue!");
            }
        });
});


