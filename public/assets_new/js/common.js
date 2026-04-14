// (function ($) {
//   "use strict";

//   // 🔹 Auto-initialize jQuery Validation for all forms
//   function initGlobalFormHandler() {
//     $(document).on("submit", "form", function (e) {
//       e.preventDefault();

//       const $form = $(this);

//       // Skip if already submitting
//       if ($form.data("submitting")) return;

//       // Initialize validation dynamically
//       if (!$form.data("validator")) {
//         $form.validate({
//           ignore: [],
//           errorClass: "text-danger",
//           errorElement: "span",
//           highlight: function (el) {
//             $(el).addClass("is-invalid");
//           },
//           unhighlight: function (el) {
//             $(el).removeClass("is-invalid");
//           }
//         });
//       }

//       // Validate form before submit
//       if (!$form.valid()) return;

//       const actionUrl = $form.attr("action") || window.location.href;
//       const method = $form.attr("method") || "POST";
//       const formData = new FormData($form[0]);
//       const $submitBtn = $form.find('[type="submit"], .btn-submit').first();

//       // Disable button while submitting
//       $form.data("submitting", true);
//       const originalText = $submitBtn.html();
//       $submitBtn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

//       // 🔹 Handle AJAX submit
//       $.ajax({
//         url: actionUrl,
//         type: method,
//         data: formData,
//         processData: false,
//         contentType: false,
//         success: function (response) {
//           alert("✅ Form submitted successfully!");

//           // If modal, close it
//           const $modal = $form.closest(".modal");
//           if ($modal.length) $modal.modal("hide");

//           // Reset form
//           $form[0].reset();

//           // Optional: trigger custom success event
//           $form.trigger("formSuccess", [response]);
//         },
//         error: function (xhr) {
//           console.error(xhr.responseText);
//           alert("❌ Error submitting form!");
//         },
//         complete: function () {
//           $submitBtn.prop("disabled", false).html(originalText);
//           $form.data("submitting", false);
//         }
//       });
//     });
//   }

//   // 🔹 Add/Remove Dynamic Fields (only if "Add More" button exists)
//   function initAddMoreFields() {
//     $(document).on("click", ".add-more", function () {
//       const $container = $(this).closest("form").find(".add-more-wrapper");
//       const count = $container.find(".form-group").length;
//       if (count >= 15) return alert("⚠️ You can only add up to 15 fields!");

//       const $newField = $container.find(".form-group").first().clone();
//       $newField.find("input, textarea, select").val("");
//       $container.append($newField);
//       updateRemoveButtons($container);
//     });

//     $(document).on("click", ".remove-btn", function () {
//       const $container = $(this).closest("form").find(".add-more-wrapper");
//       $(this).closest(".form-group").remove();
//       updateRemoveButtons($container);
//     });

//     function updateRemoveButtons($container) {
//       const items = $container.find(".form-group");
//       items.find(".remove-btn").toggle(items.length > 1);
//     }
//   }

//   // 🔹 Initialize on document ready
//   $(function () {
//     initGlobalFormHandler();
//     initAddMoreFields();
//   });

// })(jQuery);
