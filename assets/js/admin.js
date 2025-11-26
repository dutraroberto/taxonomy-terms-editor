/**
 * Taxonomy Terms Editor - Admin JavaScript
 */
(function ($) {
  "use strict";

  const TTE_Admin = {
    init: function () {
      this.bindEvents();
      this.generateShortcode();
    },

    bindEvents: function () {
      $("#tte-generate-shortcode").on(
        "click",
        this.generateShortcode.bind(this)
      );
      $("#tte-copy-shortcode").on("click", this.copyShortcode.bind(this));

      // Auto-generate on field change
      $(
        "#tte-taxonomy, #tte-font-size, #tte-allow-delete, #tte-hide-empty, #tte-max-height, #tte-orderby, #tte-order"
      ).on("change input", this.generateShortcode.bind(this));
    },

    generateShortcode: function () {
      const taxonomy = $("#tte-taxonomy").val();
      const fontSize = $("#tte-font-size").val();
      const allowDelete = $("#tte-allow-delete").is(":checked") ? "yes" : "no";
      const hideEmpty = $("#tte-hide-empty").is(":checked") ? "yes" : "no";
      const maxHeight = $("#tte-max-height").val();
      const orderby = $("#tte-orderby").val();
      const order = $("#tte-order").val();

      const shortcode = `[taxonomy_editor taxonomy="${taxonomy}" font_size="${fontSize}" allow_delete="${allowDelete}" hide_empty="${hideEmpty}" max_height="${maxHeight}" orderby="${orderby}" order="${order}"]`;

      $("#tte-shortcode-result").text(shortcode);
    },

    copyShortcode: function () {
      const shortcode = $("#tte-shortcode-result").text();

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(shortcode).then(() => {
          this.showCopyFeedback();
        });
      } else {
        // Fallback for older browsers
        const textArea = document.createElement("textarea");
        textArea.value = shortcode;
        textArea.style.position = "fixed";
        textArea.style.left = "-9999px";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();

        try {
          document.execCommand("copy");
          this.showCopyFeedback();
        } catch (err) {
          console.error("Failed to copy:", err);
        }

        document.body.removeChild(textArea);
      }
    },

    showCopyFeedback: function () {
      const $feedback = $("#tte-copy-feedback");
      $feedback.addClass("show");

      setTimeout(function () {
        $feedback.removeClass("show");
      }, 2000);
    },
  };

  $(document).ready(function () {
    TTE_Admin.init();
  });
})(jQuery);
