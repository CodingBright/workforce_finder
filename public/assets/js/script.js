$(document).ready(function () {
    $('#userProfile').click(function (e) {
      e.preventDefault(); // Prevent default anchor behavior
      $('#profileSection').toggle(); // Toggle visibility
    });

    // Optional: Hide the menu when clicking outside
    $(document).click(function (e) {
      if (!$(e.target).closest('.quote_btn-container').length) {
        $('#profileSection').hide();
      }
    });
     $('#detailsBtn').click(function (e) {
      e.preventDefault(); // Prevent default anchor behavior
      $('#detailsOptions').toggle(); // Toggle visibility
    });

    // Optional: Hide the menu when clicking outside
    $(document).click(function (e) {
      if (!$(e.target).closest('.details-setting').length) {
        $('#detailsOptions').hide();
      }
    });
    
  });
