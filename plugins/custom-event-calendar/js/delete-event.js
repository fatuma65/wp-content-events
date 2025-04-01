// javascript to send ajax request
jQuery(document).ready(function ($) {
    $(".card__buttons--delete a").on("click", function (e) {
      e.preventDefault();
      let eventID = $(this).data('event-id');
      if(!eventID) {
          alert('event ID missing');
          return;
      }

      if(!confirm('Are you sure you want to delete this event?')) {
        return;
      }
  
      let eventdata = {
        action: "prowp_delete_event_content",
        _wpnonce: delete_object.nonce,
        event_id: eventID,
      };  
      $.ajax({
        type: "POST",
        url: delete_object.ajax_url,
        data: eventdata,
        dataType: "json",
        success: function (response) {
          if (!response.success) {
            console.log("Error" + response);
            alert("error" + response.data.message + "Something went wrong");
            return;
          } else {
            window.location.reload();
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
  

jQuery(document).ready(function($) {
  $(".card__buttons--delete a").on("click", function(e) {
      e.preventDefault();
      
      let eventID = $(this).data('event-id');
      console.log(eventID);
      if (!eventID) {
          alert('Event ID missing');
          return;
      }

      // Confirm if user wants to delete the event
      if (!confirm('Are you sure you want to delete this event?')) {
          return;
      }

      let eventdata = {
          action: "prowp_delete_event_content",
          security: delete_object.nonce,
          event_id: eventID
      };

      $.ajax({
          type: "POST",
          url: delete_object.ajax_url,
          data: eventdata,
          dataType: "json",
          success: function(response) {
              if (response.success) {
                  alert(response.data.message);
                  window.location.reload();
              } else {
                  console.error("Error: " + response.data.message);
                  alert("Error: " + response.data.message);
              }
          },
          error: function(jqXHR, textStatus, errorThrown) {
              console.error("AJAX Error:", textStatus, errorThrown);
              alert("AJAX Error - Check console for details");
          }
      });
  });
});