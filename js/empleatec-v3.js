(function($){
  function openCompany(card){
    if(!card) return;
    var $card=$(card), logo=$card.attr('data-logo')||'';
    $('#companyModalName').text($card.attr('data-name')||'Empresa');
    $('#companyModalSector').text($card.attr('data-sector')||'');
    $('#companyModalLocation').text($card.attr('data-location')||'Ubicación no registrada');
    $('#companyModalAbout').text($card.attr('data-about')||'');
    $('#companyModalJobs').text($card.attr('data-jobs')||'0');
    $('#companyModalUrl').attr('href',$card.attr('data-url')||'#');
    var $logo=$('#companyModalLogo').empty();
    if(logo){$('<img>',{src:logo,alt:''}).appendTo($logo);}else{$logo.html('<i class="fa fa-building-o"></i>');}
    $('#companyQuickView').modal('show');
  }
  $(document).on('click','[data-open-company]',function(e){e.preventDefault();e.stopPropagation();openCompany($(this).closest('[data-company-card]'));});
  $(document).on('keydown','[data-company-card]',function(e){if(e.key==='Enter'){e.preventDefault();openCompany(this);}});
})(jQuery);
