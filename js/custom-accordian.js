/**
 * FAQ Accordion Functionality
 * Handles accordion behavior for FAQ sections
 */

(function ($) {
  "use strict";

  $(document).ready(function () {
    // Initialize accordion functionality
    initAccordion();
  });

  function initAccordion() {
    if ($(".accrodion-grp").length) {
      var accrodionGrp = $(".accrodion-grp");

      accrodionGrp.each(function () {
        var accrodionName = $(this).data("grp-name");
        var Self = $(this);
        var accordion = Self.find(".accrodion");

        // Add group name as class
        Self.addClass(accrodionName);

        // Hide all accordion content initially
        Self.find(".accrodion .accrodion-content").hide();

        // Show active accordion content
        Self.find(".accrodion.active").find(".accrodion-content").show();

        // Bind click events to accordion titles
        accordion.each(function () {
          $(this)
            .find(".accrodion-title")
            .on("click", function () {
              var $parent = $(this).parent();
              var $content = $parent.find(".accrodion-content");

              // If this accordion is not already active
              if (!$parent.hasClass("active")) {
                // Close all accordions in this group
                $(".accrodion-grp." + accrodionName)
                  .find(".accrodion")
                  .removeClass("active");
                $(".accrodion-grp." + accrodionName)
                  .find(".accrodion .accrodion-content")
                  .slideUp(300);

                // Open clicked accordion
                $parent.addClass("active");
                $content.slideDown(300);
              }
            });
        });
      });
    }
  }
})(jQuery);
