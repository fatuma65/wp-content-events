// javascript to send ajax request
jQuery(document).ready(function ($) {
  $("#updateEvent").on("click", function (e) {
    e.preventDefault();

    let eventID = new URLSearchParams(window.location.search).get('event_id');
    console.log(eventID);
    if(!eventID) {
        alert('event ID missing');
        return;
    }

    let eventdata = {
      action: "update_event_data",
      _wpnonce: ajax_object.nonce,
      event_id: eventID,
      event_title: $("#event_title").val(),
      event_description: $("#event_description").val(),
      start_date: $("#start_date").val(),
      end_date: $("#end_date").val(),
    };

    console.log(eventdata);

    $.ajax({
      type: "POST",
      url: ajax_object.ajax_url,
      data: eventdata,
      dataType: "json",
      success: function (response) {
        if (!response.success) {
          console.log("Error" + response);
          alert("error:" , response.data.message , "Something went wrong");
          return;
        } else {
          console.log(response);
          window.location.href = ajax_object.admin_url + 'admin.php?page=manage-events';
          return;
        }
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.error("Ajax Error" + jqXHR, errorThrown);
        alert("Error saving event.");
      },
    });
  });
});
