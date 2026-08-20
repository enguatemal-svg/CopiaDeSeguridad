
jQuery(function($) {



	"use strict";


	
	/**
	 * introLoader - Preloader
	 */
	$("#introLoader").introLoader({
		animation: {
				name: 'gifLoader',
				options: {
						ease: "easeInOutCirc",
						style: 'dark bubble',
						delayBefore: 500,
						delayAfter: 0,
						exitTime: 300
				}
		}
	});	
	
	
	
	/**
	 * Navegación pública
	 * "Cómo funciona" se mantiene dentro de Inicio, pero ya no se duplica en la barra superior.
	 */
	$('#responsive-menu a[href*="#como-funciona"]').closest('li').remove();

	/**
	 * Pulido de formularios V3.1.2
	 * Señala campos obligatorios sin modificar la lógica de validación existente.
	 */
	$('input[required], select[required], textarea[required]').each(function() {
		var $field = $(this);
		var $group = $field.closest('.form-group');
		var $label = $group.find('label').first();
		if ($label.length && $label.text().indexOf('*') === -1 && !$label.find('.required-marker-v32').length) {
			$label.append(' <span class="required-marker-v32" aria-hidden="true">*</span>');
		}
	});
	$('.post-form-wrapper').each(function() {
		if ($(this).find('[required]').length && !$(this).find('.required-note-v32').length) {
			$(this).prepend('<p class="required-note-v32"><span>*</span> Campos obligatorios</p>');
		}
	});

	/** Traducciones heredadas visibles en menús de perfil. */
	var menuTranslations = {
		'Cualidades Profesionales': 'Certificaciones',
		'Entrenamiento y Taller': 'Cursos y talleres',
		'Calificaciones Academicas': 'Educación',
		'Calificaciones Académicas': 'Educación',
		'Empleos Presentados': 'Mis postulaciones',
		'Empleos Publicados': 'Mis vacantes',
		'Publicar Empleo': 'Publicar vacante',
		'Descripción Empresa': 'Perfil público',
		'Salir': 'Cerrar sesión'
	};
	$('.admin-user-menu a').each(function() {
		var $a = $(this);
		$a.contents().filter(function(){ return this.nodeType === 3; }).each(function(){
			var current = $.trim(this.nodeValue);
			if (menuTranslations[current]) this.nodeValue = ' ' + menuTranslations[current];
		});
	});

	/** Los mensajes positivos desaparecen suavemente; errores y advertencias permanecen visibles. */
	$('.system-message-v32.alert-success').delay(5000).fadeOut(450);

	/**
	 * Sticky Header
	 * Conservamos navbar-default durante el scroll para mantener la misma altura y distribución.
	 */
	$(".container-wrapper").waypoint(function() {
			$(".navbar").toggleClass("navbar-sticky-function navbar-sticky");
			return false;
	}, { offset: "-20px" });
	
	
	
	/**
	 * Main Menu Slide Down Effect
	 */
	 
	// Mouse-enter dropdown
	$('#navbar li').on("mouseenter", function() {
			$(this).find('ul').first().stop(true, true).delay(350).slideDown(500, 'easeInOutQuad');
	});

	// Mouse-leave dropdown
	$('#navbar li').on("mouseleave", function() {
			$(this).find('ul').first().stop(true, true).delay(100).slideUp(150, 'easeInOutQuad');
	});
	
	
	
	/**
	 * Effect to Bootstrap Dropdown
	 */
	$('.bt-dropdown-click').on('show.bs.dropdown', function(e) {   
		$(this).find('.dropdown-menu').first().stop(true, true).slideDown(500, 'easeInOutQuad'); 
	}); 
	$('.bt-dropdown-click').on('hide.bs.dropdown', function(e) { 
		$(this).find('.dropdown-menu').first().stop(true, true).slideUp(250, 'easeInOutQuad'); 
	});
	
	
	
	/**
	 * Icon Change on Collapse
	 */
	$('.collapse.in').prev('.panel-heading').addClass('active');
	$('.bootstarp-accordion, .bootstarp-toggle').on('show.bs.collapse', function(a) {
		$(a.target).prev('.panel-heading').addClass('active');
	})
	.on('hide.bs.collapse', function(a) {
		$(a.target).prev('.panel-heading').removeClass('active');
	});
	
	
	
	/**
	 * Slicknav - a Mobile Menu
	 */
	var $slicknav_label;
	$('#responsive-menu').slicknav({
		duration: 500,
		easingOpen: 'easeInExpo',
		easingClose: 'easeOutExpo',
		closedSymbol: '<i class="fa fa-plus"></i>',
		openedSymbol: '<i class="fa fa-minus"></i>',
		prependTo: '#slicknav-mobile',
		allowParentLinks: true,
		label:"" 
	});
	
	
	
	/**
	 * Smooth scroll to anchor
	 */
	$('a.anchor[href*=#]:not([href=#])').on("click",function() {
		if (location.pathname.replace(/^\//,'') == this.pathname.replace(/^\//,'') && location.hostname == this.hostname) {
			var target = $(this.hash);
			target = target.length ? target : $('[name=' + this.hash.slice(1) +']');
			if (target.length) {
				$('html,body').animate({
					scrollTop: (target.offset().top - 90) // 90 offset for navbar menu
				}, 1000);
				return false;
			}
		}
	});
	
	
	
	/**
	 * Another Bootstrap Toggle
	 */
	$('.another-toggle').each(function(){
		if( $('h4',this).hasClass('active') ){
			$(this).find('.another-toggle-content').show();
		}
	});
	$('.another-toggle h4').click(function(){
		if( $(this).hasClass('active') ){
			$(this).removeClass('active');
			$(this).next('.another-toggle-content').slideUp();
		} else {
			$(this).addClass('active');
			$(this).next('.another-toggle-content').slideDown();
		}
	});
	

	
	/**
	 *  Arrow for Menu has sub-menu
	 */
	/* if ($(window).width() > 992) {
		$(".navbar-arrow > ul > li").has("ul").children("a").append("<i class='arrow-indicator fa fa-angle-down'></i>");
	} */
	
	if ($(window).width() > 992) {
		$(".navbar-arrow ul ul > li").has("ul").children("a").append("<i class='arrow-indicator fa fa-angle-right'></i>");
	}
	
	
	
	/**
	 * Back To Top
	 */
	$(window).scroll(function(){
		if($(window).scrollTop() > 500){
			$("#back-to-top").fadeIn(200);
		} else{
			$("#back-to-top").fadeOut(200);
		}
	});
	$('#back-to-top').on("click",function() {
			$('html, body').animate({ scrollTop:0 }, '800');
			return false;
	});
	
	
	
	/**
	 * Bootstrap Tooltip
	 */
	$(function () {
		$('[data-toggle="tooltip"]').tooltip()
	})
	
	
	
	/**
	 * Placeholder
	 */
	$("input, textarea").placeholder();


	
	/**
	 * Latest Job Ticker
	 */
	$('.latest-job-ticker').easyTicker({
		visible: 1,
		interval: 4000
	});
	
	
	
	/**
	 * Responsive Grid
	 */
	$('.grid-category-wrapper').responsivegrid({
		gutter : '20px',
		itemSelector : '.grid-category-item',
		'breakpoints': {
			'desktop' : {
				'range' : '1200-',
				'options' : {
					'column' : 20,
				}
			},
			'tablet-landscape' : {
				'range' : '1000-1200',
				'options' : {
					'column' : 20,
				}
			},
			'tablet-portrate' : {
				'range' : '767-1000',
				'options' : {
					'column' : 10,
					'itemHeight' : '30%',
				}
			},
			'mobile' : {
				'range' : '-767',
				'options' : {
					'column' : 5,
				}
			},
		}
	});
	
	
	
	/**
	 * Counter - Number animation
	 */
	$(".counter").countimator();
	
	
	
	/**
	 * Price Range Slider
	 */
	$("#price_range").ionRangeSlider({
		type: "double",
		grid: true,
		min: 0,
		max: 1000,
		from: 200,
		to: 800,
		prefix: "$"
	});
	
	
	
	/**
	 * Custom File input
	 */
	$('.file-input').jfilestyle({
		buttonText : 'Seleccionar archivo'
	});
	
	
	
	/**
	 * WYSIHTML5 -  A better approach to rich text editing
	 */
	$('.bootstrap3-wysihtml5').wysihtml5({});

	
	
	/**
	 * Tokenfield for Bootstrap
	 * http://sliptree.github.io/bootstrap-tokenfield/
	 */
	 
	$('.tokenfield').tokenfield()
	
	// Autocomplete Tagging
	var engine = new Bloodhound({
		local: [{value: 'red'}, {value: 'blue'}, {value: 'green'} , {value: 'yellow'}, {value: 'violet'}, {value: 'brown'}, {value: 'purple'}, {value: 'black'}, {value: 'white'}],
		datumTokenizer: function(d) {
			return Bloodhound.tokenizers.whitespace(d.value);
		},
		queryTokenizer: Bloodhound.tokenizers.whitespace
	});
	engine.initialize();
	$('#autocompleteTagging').tokenfield({
		typeahead: [null, { source: engine.ttAdapter() }]
	});
	
	
	
	/**
	 * Slick for Carousel
	 */
	$('.slick-carousel-4-col').slick({
		dots: true,
		infinite: true,
		speed: 500,
		slidesToShow: 4,
		slidesToScroll: 4,
		responsive: [
			{
			breakpoint: 1199,
			settings: {
				slidesToShow: 4,
				}
			}, 
			{
			breakpoint: 991,
			settings: {
				slidesToShow: 3,
				}
			}, 
			{
			breakpoint: 767,
			settings: {
				slidesToShow: 2,
				}
			}, 
			{
			breakpoint: 480,
			settings: {
				slidesToShow: 1,
				}
			}
		]
	});

	
	
})(jQuery);




