$('#gbLinks').on('click', function(e) {
    var genome = $('#customeGB').val() || $('#genomebuilder').val();
    window.open(e.currentTarget.getAttribute('data-url') + encodeURIComponent(genome));
    return false;
});
