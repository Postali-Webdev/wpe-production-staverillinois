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

	var header = $("header");
	$(document).scroll(function() {
		var scroll = $(document).scrollTop();

		if (scroll >= 10) {
			header.addClass('drop-shadow');
		} else {
			header.removeClass('drop-shadow');
		}
	});

	//Hamburger animation
	var hamburger = $('#menu-icon');
	hamburger.click(function() {
	   hamburger.toggleClass('active');
	  // Add class to prevent body scroll when menu open
	  $('body').toggleClass('menu-open');
	   return false;
	});
	
	// Toggle mobile menu
	$('.toggle-nav').click(function() {

	$('#header-top_menu').slideToggle(200);
	});
	//Close navigation on #menu-icon tap
	$('.toggle-nav.active').click(function() {		 
		$('#header-top_menu').slideUp(200);
	});	

	$(document).ready(function() {

		if ($(window).width() < 992) {
			// Append a div that opens nested <ul> while maintaining clickability of parent <li><a>
			$('#header-top_menu > ul > li.menu-item-has-children').append('<div class="accordion-toggle"></div>');
			$('#header-top_menu > ul > li.menu-item-has-children>a, #header-top_menu > ul > li > .accordion-toggle').click(function() {
			$(this).parent().find('> ul').slideToggle(200);
			$(this).toggleClass('toggle-background');
			$(this).find('.at-icon').toggleClass('toggle-rotate');
		});
		}
		else {
			$('body.home #main-content-wrapper').addClass("home-mobile");
		}
	});
	

	// Sidebar view more menu option for hiding / showing content
	$(document).ready(function() {
		$(".show-hide a[href]").click(function () {
		  $( ".sidebar .sub-menu" ).slideToggle({
			  duration: 500,
		  });
		  $(this).text($(this).text() == 'View More' ? 'View Less' : 'View More');
		});  
	});

	  // Clicking on the accordion header title...
	$(".accordions").on("click", ".accordions_title", function() {
	  
	// will (slide) toggle the related panel.
	$(this).toggleClass("active").next().slideToggle();
	});

    //keeps menu expanded so user can tab through sub-menu, then closes menu after user tabs away from last child
    $(document).ready(function() {
        $('.menu-item-has-children').on('focusin', function() {
            var subMenu = $(this).find('.sub-menu');
            subMenu.css({'display':'block', 'opacity':'1', 'visibility':'visible'});
            $(this).find('.sub-menu > li:last-child').on('focusout', function() {
                console.log('blur!');
                subMenu.css('display', 'none');
            });
        });
        
        $('.menu-item-has-children').on('mouseover', function() {
            var subMenu = $(this).find('.sub-menu');
            subMenu.css({'display':'block', 'opacity':'1', 'visibility':'visible'});

            $(this).on('mouseout', function() {
                console.log('blur!');
                subMenu.css('display', 'none');
            });
        });
    });

});