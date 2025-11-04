/**
 * Theme scripting
 *
 * @package Postali Child
 * @author Postali LLC
 */
/*global jQuery: true */
/*jslint white: true */
/*jshint browser: true, jquery: true */

jQuery( function ( $ ) {
	"use strict";

	//caches a jQuery object containing the header element


	$(document).ready(function() {

		if ($(window).width() > 992) {
			$('header').addClass('clear-background');
			var header = $('header');
			$(window).scroll(function() {
				var scroll = $(document).scrollTop();

				if (scroll >= 10) {
					header.addClass('blue-background').removeClass('clear-background');
				} else {
					header.removeClass('blue-background').addClass('clear-background');
				}
			});
		}
		else {
			$('body.home #main-content-wrapper').addClass("home-mobile");
		}
	});
	
	// View/Hide Menu Snippet
	$(document).ready(function() {
		$(".show-hide a[href]").click(function () {
			$( ".sidebar .sub-menu" ).slideToggle({
				duration: 500,
			});
			$(this).text($(this).text() == 'View More' ? 'View Less' : 'View More');
		});  

		$('.tab-content-container .tab-content').hide();
		// Then show the first content div
		$('.tab-content-container .tab-content:first').show();
		// Add active class to the first tab link
		$('ul.tab-selectors li:first').addClass('active');
		// Functionality when a tab is clicked
		$('ul.tab-selectors li a').click(function(){
			// Firstly remove the current active class
			$('ul.tab-selectors li').removeClass('active');
			// Apply active class to the parent(li) of the link tag
			$(this).parent().addClass('active');
			// Set currentTab to this link
			var currentTab = $(this).attr('href');
			// Hide away all tabs 
			$('.tab-content-container .tab-content').hide();   
			// show the current tab
			$(currentTab).show();
			// Stop default link action from happening
			return false;
		}); 
	});
});