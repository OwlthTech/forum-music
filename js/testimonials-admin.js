jQuery(document).ready(function ($) {
  console.log("Testimonials Admin Script Loaded");

  let reviewCounter = $(".single-review:not(.review-template)").length;

  // Add new review
  $(document).on("click", ".add-new-review", function (e) {
    e.preventDefault();
    console.log("Adding new review...");

    // Get template HTML
    const templateHtml = $(".review-template").html();
    if (!templateHtml) {
      console.error("No template found");
      return;
    }

    const newIndex = reviewCounter;

    // Replace placeholders with actual index
    const newReviewHtml = templateHtml.replace(/\{\{INDEX\}\}/g, newIndex);

    // Remove placeholder message
    $(".no-reviews-placeholder").remove();

    // Create new review element
    const newReview = $(
      '<div class="single-review" data-review-index="' +
        newIndex +
        '">' +
        newReviewHtml +
        "</div>"
    );

    // Add to container
    $("#reviews-container").append(newReview);

    // Update counter
    reviewCounter++;

    console.log("Review added with index:", newIndex);
  });

  // Remove review
  $(document).on("click", ".remove-review", function (e) {
    e.preventDefault();

    if (confirm("Are you sure you want to remove this review?")) {
      const reviewItem = $(this).closest(".single-review");
      reviewItem.fadeOut(300, function () {
        $(this).remove();

        // Show placeholder if no reviews
        if ($(".single-review:not(.review-template)").length === 0) {
          showNoReviewsPlaceholder();
        }

        // Reindex remaining reviews
        reindexReviews();
      });
    }
  });

  // Image selection
  $(document).on("click", ".select-customer-image", function (e) {
    e.preventDefault();

    const button = $(this);
    const container = button.closest(".image-upload-field");
    const hiddenInput = container.find(".image-id-field");
    const preview = container.find(".image-preview");
    const removeButton = container.find(".remove-customer-image");

    // Check if wp.media exists
    if (typeof wp === "undefined" || typeof wp.media === "undefined") {
      alert("WordPress media library not available. Please refresh the page.");
      return;
    }

    const mediaUploader = wp.media({
      title: "Select Customer Image",
      button: {
        text: "Use This Image",
      },
      multiple: false,
      library: {
        type: "image",
      },
    });

    mediaUploader.on("select", function () {
      const attachment = mediaUploader
        .state()
        .get("selection")
        .first()
        .toJSON();

      // Set image ID
      hiddenInput.val(attachment.id);

      // Show preview
      const imageUrl =
        attachment.sizes && attachment.sizes.medium
          ? attachment.sizes.medium.url
          : attachment.url;

      preview.html('<img src="' + imageUrl + '" alt="Customer Image">');

      // Update buttons
      button.text("Change Image");
      removeButton.show();
    });

    mediaUploader.open();
  });

  // Remove image
  $(document).on("click", ".remove-customer-image", function (e) {
    e.preventDefault();

    if (confirm("Are you sure you want to remove this image?")) {
      const container = $(this).closest(".image-upload-field");

      container.find(".image-id-field").val("");
      container.find(".image-preview").empty();
      container.find(".select-customer-image").text("Select Image");
      $(this).hide();
    }
  });

  // Form validation
  $("form#post").on("submit", function (e) {
    let hasErrors = false;
    let errorMessage = "";

    $(".single-review:not(.review-template)").each(function (index) {
      const customerName = $(this)
        .find('input[name*="[customer_name]"]')
        .val()
        .trim();
      const reviewContent = $(this)
        .find('textarea[name*="[review_content]"]')
        .val()
        .trim();

      if (!customerName || !reviewContent) {
        hasErrors = true;
        $(this).find(".review-header").css("border-left", "4px solid #dc3232");
        errorMessage =
          "Please fill in Customer Name and Review Content for all reviews.";
      } else {
        $(this).find(".review-header").css("border-left", "none");
      }
    });

    if (hasErrors) {
      alert(errorMessage);
      e.preventDefault();
      return false;
    }
  });

  // Helper functions
  function reindexReviews() {
    $(".single-review:not(.review-template)").each(function (index) {
      $(this).attr("data-review-index", index);
      $(this)
        .find(".review-title")
        .text("Review " + (index + 1));

      // Update field names
      $(this)
        .find("input, textarea, select")
        .each(function () {
          const name = $(this).attr("name");
          if (name) {
            const newName = name.replace(/\[\d+\]/, "[" + index + "]");
            $(this).attr("name", newName);
          }
        });
    });

    reviewCounter = $(".single-review:not(.review-template)").length;
  }

  function showNoReviewsPlaceholder() {
    const placeholder = `
            <div class="no-reviews-placeholder">
                <div class="placeholder-content">
                    <span class="dashicons dashicons-testimonial"></span>
                    <h4>No Reviews Added Yet</h4>
                    <p>Click "Add New Review" to start adding customer testimonials.</p>
                </div>
            </div>
        `;
    $("#reviews-container").html(placeholder);
  }
});
