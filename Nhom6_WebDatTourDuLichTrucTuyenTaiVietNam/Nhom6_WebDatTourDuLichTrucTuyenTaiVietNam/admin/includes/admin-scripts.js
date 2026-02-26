$(document).ready(function() {
    // Toggle sidebar on mobile
    $('.menu-toggle').click(function() {
        $('.admin-sidebar').toggleClass('show');
    });
    
    // Toggle submenus
    $('.has-submenu > a').click(function(e) {
        e.preventDefault();
        $(this).parent().toggleClass('open');
    });
    
    // Close sidebar when clicking outside
    $(document).click(function(e) {
        if (!$(e.target).closest('.admin-sidebar').length && 
            !$(e.target).closest('.menu-toggle').length && 
            $('.admin-sidebar').hasClass('show')) {
            $('.admin-sidebar').removeClass('show');
        }
    });
    
    // User profile dropdown
    $('.user-profile').click(function(e) {
        e.stopPropagation();
        $(this).find('.dropdown-menu').toggle();
    });
    
    // Close dropdown when clicking outside
    $(document).click(function() {
        $('.dropdown-menu').hide();
    });
});