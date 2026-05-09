$(function() {
	"use strict";
	new PerfectScrollbar(".header-message-list"), new PerfectScrollbar(".header-notifications-list"), $(".mobile-search-icon").on("click", function() {
		$(".search-bar").addClass("full-search-bar")
	}), $(".search-close").on("click", function() {
		$(".search-bar").removeClass("full-search-bar")
	}), $(".mobile-toggle-menu").on("click", function() {
		$(".wrapper").addClass("toggled")
	}), $(".toggle-icon").click(function() {
		$(".wrapper").hasClass("toggled") ? ($(".wrapper").removeClass("toggled"), $(".sidebar-wrapper").unbind("hover")) : ($(".wrapper").addClass("toggled"), $(".sidebar-wrapper").hover(function() {
			$(".wrapper").addClass("sidebar-hovered")
		}, function() {
			$(".wrapper").removeClass("sidebar-hovered")
		}))
	}), $(document).ready(function() {
		$(window).on("scroll", function() {
			$(this).scrollTop() > 300 ? $(".back-to-top").fadeIn() : $(".back-to-top").fadeOut()
		}), $(".back-to-top").on("click", function() {
			return $("html, body").animate({
				scrollTop: 0
			}, 600), !1
		})
	}), $(function() {
		for (var e = window.location, o = $(".metismenu li a").filter(function() {
				return this.href == e
			}).addClass("").parent().addClass("mm-active"); o.is("li");) o = o.parent("").addClass("mm-show").parent("").addClass("mm-active")
	}), $(function() {
		$("#menu").metisMenu()
	}), $(".chat-toggle-btn").on("click", function() {
		$(".chat-wrapper").toggleClass("chat-toggled")
	}), $(".chat-toggle-btn-mobile").on("click", function() {
		$(".chat-wrapper").removeClass("chat-toggled")
	}), $(".email-toggle-btn").on("click", function() {
		$(".email-wrapper").toggleClass("email-toggled")
	}), $(".email-toggle-btn-mobile").on("click", function() {
		$(".email-wrapper").removeClass("email-toggled")
	}), $(".compose-mail-btn").on("click", function() {
		$(".compose-mail-popup").show()
	}), $(".compose-mail-close").on("click", function() {
		$(".compose-mail-popup").hide()
	}), $(".switcher-btn").on("click", function() {
		$(".switcher-wrapper").toggleClass("switcher-toggled")
	}), $(".close-switcher").on("click", function() {
		$(".switcher-wrapper").removeClass("switcher-toggled")
	}), $("#lightmode").on("click", function() {
		$("html").attr("class", "light-theme")
	}), $("#darkmode").on("click", function() {
		$("html").attr("class", "dark-theme")
	}), $("#semidark").on("click", function() {
		$("html").attr("class", "semi-dark")
	}), $("#minimaltheme").on("click", function() {
		$("html").attr("class", "minimal-theme")
	}), $("#headercolor1").on("click", function() {
		$("html").addClass("color-header headercolor1"), $("html").removeClass("headercolor2 headercolor3 headercolor4 headercolor5 headercolor6 headercolor7 headercolor8")
	}), $("#headercolor2").on("click", function() {
		$("html").addClass("color-header headercolor2"), $("html").removeClass("headercolor1 headercolor3 headercolor4 headercolor5 headercolor6 headercolor7 headercolor8")
	}), $("#headercolor3").on("click", function() {
		$("html").addClass("color-header headercolor3"), $("html").removeClass("headercolor1 headercolor2 headercolor4 headercolor5 headercolor6 headercolor7 headercolor8")
	}), $("#headercolor4").on("click", function() {
		$("html").addClass("color-header headercolor4"), $("html").removeClass("headercolor1 headercolor2 headercolor3 headercolor5 headercolor6 headercolor7 headercolor8")
	}), $("#headercolor5").on("click", function() {
		$("html").addClass("color-header headercolor5"), $("html").removeClass("headercolor1 headercolor2 headercolor4 headercolor3 headercolor6 headercolor7 headercolor8")
	}), $("#headercolor6").on("click", function() {
		$("html").addClass("color-header headercolor6"), $("html").removeClass("headercolor1 headercolor2 headercolor4 headercolor5 headercolor3 headercolor7 headercolor8")
	}), $("#headercolor7").on("click", function() {
		$("html").addClass("color-header headercolor7"), $("html").removeClass("headercolor1 headercolor2 headercolor4 headercolor5 headercolor6 headercolor3 headercolor8")
	}), $("#headercolor8").on("click", function() {
		$("html").addClass("color-header headercolor8"), $("html").removeClass("headercolor1 headercolor2 headercolor4 headercolor5 headercolor6 headercolor7 headercolor3")
	})



   // sidebar colors 


    $('#sidebarcolor1').click(theme1);
    $('#sidebarcolor2').click(theme2);
    $('#sidebarcolor3').click(theme3);
    $('#sidebarcolor4').click(theme4);
    $('#sidebarcolor5').click(theme5);
    $('#sidebarcolor6').click(theme6);
    $('#sidebarcolor7').click(theme7);
    $('#sidebarcolor8').click(theme8);

    function theme1() {
      $('html').attr('class', 'color-sidebar sidebarcolor1');
    }

    function theme2() {
      $('html').attr('class', 'color-sidebar sidebarcolor2');
    }

    function theme3() {
      $('html').attr('class', 'color-sidebar sidebarcolor3');
    }

    function theme4() {
      $('html').attr('class', 'color-sidebar sidebarcolor4');
    }
	
	function theme5() {
      $('html').attr('class', 'color-sidebar sidebarcolor5');
    }
	
	function theme6() {
      $('html').attr('class', 'color-sidebar sidebarcolor6');
    }

    function theme7() {
      $('html').attr('class', 'color-sidebar sidebarcolor7');
    }

    function theme8() {
      $('html').attr('class', 'color-sidebar sidebarcolor8');
    }

    // Real-time Search Functionality
    var allMenuItems = [];
    
    // Collect all menu items on page load
    function collectMenuItems() {
      allMenuItems = [];
      $('#menu li a').each(function() {
        var text = $(this).find('.menu-title').text().trim();
        var href = $(this).attr('href');
        var icon = $(this).find('[class*="bx"]').attr('class');
        
        if (text && href && href !== 'javascript:;' && href !== 'javascript:void(0);' && href !== '#') {
          allMenuItems.push({
            text: text,
            href: href,
            icon: icon
          });
        }
        
        // Also collect submenu items (Add/All links)
        $(this).next('ul').find('a').each(function() {
          var subText = $(this).text().trim().replace('Add ', '').replace('All ', '');
          var mainText = text;
          var fullText = mainText + ' - ' + $(this).text().trim();
          var subHref = $(this).attr('href');
          
          if (subHref && subHref !== 'javascript:;' && subHref !== 'javascript:void(0);' && subHref !== '#') {
            allMenuItems.push({
              text: fullText,
              href: subHref,
              icon: 'bx bx-right-arrow-alt'
            });
          }
        });
      });
    }
    
    // Initialize search functionality
    $(function() {
      collectMenuItems();
      
      var searchInput = $('.search-control');
      var searchShowBtn = $('.search-show');
      
      // Create results container
      var resultsContainer = $('<div class="search-results-dropdown" style="display:none; position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ddd; border-radius: 4px; max-height: 400px; overflow-y: auto; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.1);"></div>');
      searchInput.parent().append(resultsContainer);
      
      // Search input handler
      searchInput.on('keyup', function() {
        var query = $(this).val().toLowerCase().trim();
        
        if (query.length === 0) {
          resultsContainer.hide();
          searchInput.removeClass('has-results');
          return;
        }
        
        // Filter menu items
        var filtered = allMenuItems.filter(function(item) {
          return item.text.toLowerCase().indexOf(query) !== -1;
        });
        
        if (filtered.length === 0) {
          resultsContainer.html('<div style="padding: 15px; text-align: center; color: #999;">No results found</div>');
          searchInput.addClass('has-results');
          resultsContainer.show();
          return;
        }
        
        // Build results HTML
        var html = '';
        filtered.forEach(function(item, index) {
          if (index < 10) { // Limit to 10 results
            html += '<a href="' + item.href + '" class="search-result-item" style="display: block; padding: 12px 15px; border-bottom: 1px solid #f0f0f0; text-decoration: none; color: #333; transition: background 0.2s;">';
            html += '<i class="' + item.icon + '" style="margin-right: 8px;"></i>';
            html += '<span>' + item.text + '</span>';
            html += '</a>';
          }
        });
        
        resultsContainer.html(html);
        resultsContainer.show();
        searchInput.addClass('has-results');
        
        // Add hover effects
        $('.search-result-item').hover(
          function() { $(this).css('background-color', '#f5f5f5'); },
          function() { $(this).css('background-color', 'white'); }
        );
      });

      // Navigate reliably even when input blur hides the dropdown quickly.
      resultsContainer.on('mousedown', '.search-result-item', function(e) {
        e.preventDefault();
        var targetUrl = $(this).attr('href');
        if (targetUrl && targetUrl !== '#') {
          window.location.assign(targetUrl);
        }
      });
      
      // Close results on input blur
      searchInput.on('blur', function() {
        setTimeout(function() {
          resultsContainer.hide();
        }, 250);
      });
      
      // Close results on escape key
      $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
          resultsContainer.hide();
          searchInput.val('').removeClass('has-results');
        }
      });
    });








});