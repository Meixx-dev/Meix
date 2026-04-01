// Use jQuery noConflict safely
$.noConflict();

jQuery(document).ready(function($) {
    "use strict";

    // ========================
    // SelectFX for custom selects
    // ========================
    [].slice.call(document.querySelectorAll('select.cs-select')).forEach(function(el) {
        new SelectFx(el);
    });

    // Initialize bootstrap selectpicker
    if ($.fn.selectpicker) {
        $('.selectpicker').selectpicker();
    }

    // ========================
    // Sidebar toggle
    // ========================
    $('#menuToggle').on('click', function(event) {
        event.preventDefault();
        $('body').toggleClass('open');
    });

    // ========================
    // Search trigger
    // ========================
    $('.search-trigger').on('click', function(event) {
        event.preventDefault();
        event.stopPropagation();
        $('.search-trigger').parent('.header-left').addClass('open');
    });

    $('.search-close').on('click', function(event) {
        event.preventDefault();
        event.stopPropagation();
        $('.search-trigger').parent('.header-left').removeClass('open');
    });

    // ========================
    // User menu toggle
    // ========================
    $('.user-area > a').on('click', function(event) {
        event.preventDefault();
        event.stopPropagation();
        $(this).parent().toggleClass('open');
    });

    // ========================
    // Bootstrap dropdowns (ensures sidebar works)
    // ========================
    $('.menu-item-has-children > a.dropdown-toggle').off('click'); // remove old handlers
    $('.dropdown-toggle').dropdown(); // initialize dropdowns

    // ========================
    // Optional: click outside closes user menu
    // ========================
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.user-area').length) {
            $('.user-area').removeClass('open');
        }
    });

    // ========================
    // DataTables safe init (if table exists)
    // ========================
    if ($.fn.DataTable) {
        $('#familyTable').DataTable({
            dom: 'Bfrtip',
            buttons: [
                { extend: 'print', text: ' Print' },
                { extend: 'excel', text: ' Excel' },
                { extend: 'pdf', text: ' PDF' },
                { extend: 'copy', text: ' Copy' }
            ],
            pageLength: 10
        });

        // Toggle family members row
        $('#familyTable tbody').on('click', 'tr.family-head', function () {
            $(this).next('.family-members-row').toggle();
        });
    }

//  function calculateAge(dateString) {
        if (!dateString) return "";
        const birthdate = new Date(dateString);
        const today = new Date();
        if (isNaN(birthdate.getTime())) return "";
        let age = today.getFullYear() - birthdate.getFullYear();
        const monthDiff = today.getMonth() - birthdate.getMonth();
        const dayDiff = today.getDate() - birthdate.getDate();
        if (monthDiff < 0 || (monthDiff === 0 && dayDiff < 0)) age--;
        return age >= 0 ? String(age) : "";
    }

    // ========================
    // Head of Family - Age
    // ========================
    $("#head_birthdate").on("change input", function() {
        const age = calculateAge(this.value);
        $("#head_age").val(age);
        console.log("Head age:", age, "Birthdate:", this.value);
    });

    // ========================
    // Family Members - Age
    // ========================
    // Delegate event to dynamically added member birthdates
    $("#memberContainer").on("change input", ".member-bdate", function() {
        const age = calculateAge(this.value);
        $(this).closest(".member-card").find(".member-age").val(age);
        console.log("Member age:", age, "Birthdate:", this.value);
    });
});
