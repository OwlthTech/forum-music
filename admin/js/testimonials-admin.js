jQuery(document).ready(function ($) {
  let reviewIndex = $(".review-item").length;

  // ======================
  // ADMIN AREA LOGIC
  // ======================

  // Add new review
  $(".add-review-btn").on("click", function () {
    const template = $(".review-item-template").html();
    const newReview = template
      .replace(/\{\{INDEX\}\}/g, reviewIndex)
      .replace(/\{\{NUMBER\}\}/g, reviewIndex + 1);

    $(".reviews-list").append(newReview);
    reviewIndex++;
    updateReviewNumbers();
  });

  // Remove review
  $(document).on("click", ".remove-review-btn", function () {
    if ($(".review-item").length > 1) {
      if (confirm("Are you sure you want to remove this review?")) {
        $(this).closest(".review-item").remove();
        updateReviewNumbers();
      }
    } else {
      alert("At least one review is required.");
    }
  });

  // Update review numbers and reindex
  function updateReviewNumbers() {
    $(".review-item").each(function (index) {
      $(this).attr("data-index", index);
      $(this)
        .find(".review-title")
        .text("Review #" + (index + 1));

      // Update all input names
      $(this)
        .find("input, textarea")
        .each(function () {
          const name = $(this).attr("name");
          if (name) {
            const newName = name.replace(/\[\d+\]/, "[" + index + "]");
            $(this).attr("name", newName);
          }
        });
    });
  }

  // Image upload functionality
  $(document).on("click", ".select-image-btn", function (e) {
    e.preventDefault();

    const button = $(this);
    const container = button.closest(".image-field");
    const hiddenInput = container.find(".image-id-input");
    const preview = container.find(".image-preview");
    const removeBtn = container.find(".remove-image-btn");

    const mediaUploader = wp.media({
      title: "Select Reviewer Image",
      button: { text: "Use Image" },
      multiple: false,
      library: { type: "image" },
    });

    mediaUploader.on("select", function () {
      const attachment = mediaUploader
        .state()
        .get("selection")
        .first()
        .toJSON();

      hiddenInput.val(attachment.id);

      const imageUrl =
        attachment.sizes && attachment.sizes.thumbnail
          ? attachment.sizes.thumbnail.url
          : attachment.url;

      preview.html(
        '<img src="' +
          imageUrl +
          '" style="max-width: 100px; height: auto; margin-top: 10px;" />'
      );
      preview.show();

      button.text("Change Image");
      removeBtn.show();
    });

    mediaUploader.open();
  });

  // Remove image
  $(document).on("click", ".remove-image-btn", function (e) {
    e.preventDefault();

    if (confirm("Are you sure you want to remove this image?")) {
      const container = $(this).closest(".image-field");

      container.find(".image-id-input").val("");
      container.find(".image-preview").html("").hide();
      container.find(".select-image-btn").text("Select Image");
      $(this).hide();
    }
  });

  // ======================
  // FRONTEND LOAD MORE LOGIC
  // ======================
  const reviews = $(".review-item.frontend"); // add 'frontend' class for site reviews
  const loadMoreBtn = $("#load-more-btn");
  let visibleCount = 3; // initially show 3

  if (reviews.length > 0) {
    reviews.each(function (index) {
      if (index >= visibleCount) {
        $(this).hide();
      }
    });

    loadMoreBtn.on("click", function () {
      let hidden = reviews.filter(":hidden");
      hidden.slice(0, 3).show();

      if (hidden.length <= 3) {
        loadMoreBtn.hide(); // hide if no more
      }
    });
  }
});
