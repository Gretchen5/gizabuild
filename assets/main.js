// Webpack Imports
import * as bootstrap from 'bootstrap';

(function () {
	'use strict';

	// Focus input if Searchform is empty
	[].forEach.call(document.querySelectorAll('.search-form'), (el) => {
		el.addEventListener('submit', function (e) {
			var search = el.querySelector('input');
			if (search.value.length < 1) {
				e.preventDefault();
				search.focus();
			}
		});
	});

	// Initialize Popovers: https://getbootstrap.com/docs/5.0/components/popovers
	var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
	var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
		return new bootstrap.Popover(popoverTriggerEl, {
			trigger: 'focus',
		});
	});
})();

(function ($) {
/*----------------------------------------
SVG Inject With Vivus(After Inject) 
------------------------------------------*/
	SVGInject(document.querySelectorAll("img.svgInject"), {
		makeIdsUnique: true,
		afterInject: function (img, svg) {
			new Vivus(svg, {
			duration: 80
			});
		}
	});
	   /* Vivus On Hover */
	   $('[data-vivus-hover]').hover(function () {
		   var svg = $(this).find('svg')[0];
		   new Vivus(svg, {
			   duration: 50
		   });
	   })
   
		 /*------------------------------
		   Parallax Motion Animation 
	   -------------------------------*/
	   $('.scene').each(function () {
		   new Parallax($(this)[0]);
	   });
   
   })(jQuery);
