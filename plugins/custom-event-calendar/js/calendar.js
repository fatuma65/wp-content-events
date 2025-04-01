document.addEventListener("DOMContentLoaded", function () {
    const calendarEl = document.getElementById("prowp-calendar");
    
    // Check if calendar element exists
    if (!calendarEl) {
        console.error("Calendar container (#prowp-calendar) not found");
        return;
    }

    // Initialize FullCalendar
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: "dayGridMonth",
        headerToolbar: {
            left: "prev,next",
            center: "title",
            right: "dayGridMonth,timeGridWeek,timeGridDay"
        },
        events: function (fetchInfo, successCallback, failureCallback) {
            jQuery.ajax({
                url: prowp_calendar_object.ajaxurl,
                type: "POST",
                dataType: "json",
                data: {
                    action: "prowp_calendar_events",
                    start: fetchInfo.startStr, 
                    end: fetchInfo.endStr, 
                    nonce: prowp_calendar_object.nonce
                },
                success: function (response) {
                    console.log("AJAX Response:", response);
                    
                    if (response && response.success) {
                        if (response.data) {
                            successCallback(response.data);
                        } else {
                            console.error("No data in response");
                            successCallback([]); 
                        }
                    } else {
                        console.error("AJAX Error:", response);
                        failureCallback(response ? response.data : "Unknown error");
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Request Failed:", status, error);
                    failureCallback(error);
                }
            });
        },
        eventClick: function (info) {
            if (info.event.extendedProps.edit_link) {
                window.location.href = info.event.extendedProps.edit_link;
            }
            if (info.event.extendedProps.add_link) {
                window.location.href = info.event.extendedProps.add_link;
            }
        },
        eventContent: function (arg) {
            const eventEl = document.createElement("div");
            eventEl.classList.add("prowp-calendar-event");
            eventEl.innerHTML = `
                <div class="prowp-calendar-event-title">${arg.event.title}</div>
                ${
                    arg.event.extendedProps.description
                        ? `<div class="prowp-calendar-event-description">${arg.event.extendedProps.description}</div>`
                        : ""
                }
            `;
            return { domNodes: [eventEl] };
        },
        loading: function(isLoading) {
            if (isLoading) {
                // Show loading indicator
                calendarEl.innerHTML = '<div class="fc-loading">Loading events...</div>';
            }
        }
    });

    calendar.render();
});