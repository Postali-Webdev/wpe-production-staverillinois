/**
 * Slick Custom
 *
 * @package Postali Child
 * @author Postali LLC
 */
/*global jQuery: true */
/*jslint white: true */
/*jshint browser: true, jquery: true */

jQuery( function ( $ ) {
	"use strict";

	$(document).ready(function() {
		smoothScroll.init({
			selector: '[data-scroll]',
			selectorHeader: null, // Selector for fixed headers (must be a valid CSS selector) [optional]
			speed: 800, // Integer. How fast to complete the scroll in milliseconds
			easing: 'easeInOutCubic', // Easing pattern to use
			offset: 200, // Integer. How far to offset the scrolling anchor location in pixels
		});
	});
	
});