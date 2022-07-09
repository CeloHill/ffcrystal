/* ----------------------------------
jQuery Timelinr 0.9.7
tested with jQuery v1.6+

Copyright 2011, CSSLab.cl
Free under the MIT license.
http://www.opensource.org/licenses/mit-license.php

instructions: http://www.csslab.cl/2011/08/18/jquery-timelinr/
---------------------------------- */

(function(window){

  settings = {
    orientation:              'horizontal', // value: horizontal | vertical, default to horizontal
    containerDiv:             '#timeline',  // value: any HTML tag or #id, default to #timeline
    datesDiv:                 '#dates',     // value: any HTML tag or #id, default to #dates
    datesSelectedClass:       'selected',   // value: any class, default to selected
    datesSpeed:               'normal',     // value: integer between 100 and 1000 (recommended) or 'slow', 'normal' or 'fast'; default to normal
    issuesDiv:                '#issues',    // value: any HTML tag or #id, default to #issues
    issuesSelectedClass:      'selected',   // value: any class, default to selected
    issuesSpeed:              'fast',       // value: integer between 100 and 1000 (recommended) or 'slow', 'normal' or 'fast'; default to fast
    issuesTransparency:       0.2,          // value: integer between 0 and 1 (recommended), default to 0.2
    issuesTransparencySpeed:  500,          // value: integer between 100 and 1000 (recommended), default to 500 (normal)
    prevButton:               '#prev',      // value: any HTML tag or #id, default to #prev
    nextButton:               '#next',      // value: any HTML tag or #id, default to #next
    arrowKeys:                'false',      // value: true | false, default to false
    startAt:                  1,            // value: integer, default to 1 (first)
    autoPlay:                 'false',      // value: true | false, default to false
    autoPlayDirection:        'forward',    // value: forward | backward, default to forward
    autoPlayPause:            5000          // value: integer (1000 = 1 seg), default to 2000 (2segs)
  }

  var timelinr = function(){
    // Checks if required elements exist on page before initializing timelinr | improvement since 0.9.55
    if ((cj(settings.datesDiv).all()).length > 0 && (cj(settings.issuesDiv).all()).length > 0) {
      // setting variables... many of them
      var howManyDates = (cj(settings.datesDiv+' li').all()).length;
      var howManyIssues =(cj(settings.issuesDiv+' li').all()).length;
      var currentDate = cj(settings.datesDiv).find('a.'+settings.datesSelectedClass);
      var currentIssue = cj(settings.issuesDiv).find('li.'+settings.issuesSelectedClass);
      var widthContainer = cj(settings.containerDiv).width();
      var heightContainer = cj(settings.containerDiv).height();
      var widthIssues = cj(settings.issuesDiv).width();
      var heightIssues = cj(settings.issuesDiv).height();
      var widthIssue = cj(settings.issuesDiv+' li').width();
      var heightIssue = cj(settings.issuesDiv+' li').height();
      var widthDates = cj(settings.datesDiv).width();
      var heightDates = cj(settings.datesDiv).height();
      var widthDate = cj(settings.datesDiv+' li').width();
      var heightDate = cj(settings.datesDiv+' li').height();
      // set positions!
      if(settings.orientation == 'horizontal') {
        cj(settings.issuesDiv).width(widthIssue*howManyIssues);
        cj(settings.datesDiv).width(widthDate*howManyDates)
        cj(settings.datesDiv).css('marginLeft',widthContainer/2-widthDate/2);
        var defaultPositionDates = parseInt(cj(settings.datesDiv).css('marginLeft').substring(0,cj(settings.datesDiv).css('marginLeft').indexOf('px')));
      } else if(settings.orientation == 'vertical') {
        cj(settings.issuesDiv).height(heightIssue*howManyIssues);
        cj(settings.datesDiv).height(heightDate*howManyDates).css('marginTop',heightContainer/2-heightDate/2);
        var defaultPositionDates = parseInt(cj(settings.datesDiv).css('marginTop').substring(0,cj(settings.datesDiv).css('marginTop').indexOf('px')));
      }

      cj(settings.datesDiv+' a').click(function(event){
        event.preventDefault();
        // first vars
        var whichIssue = cj(this).text();
        var currentIndex = cj(this).parent().prevAll().length;
        // moving the elements
        if(settings.orientation == 'horizontal') {
          cj(settings.issuesDiv).animate({'marginLeft':-widthIssue*currentIndex},{queue:false, duration:settings.issuesSpeed});
        } else if(settings.orientation == 'vertical') {
          cj(settings.issuesDiv).animate({'marginTop':-heightIssue*currentIndex},{queue:false, duration:settings.issuesSpeed});
        }
        cj(settings.issuesDiv+' li').animate({'opacity':settings.issuesTransparency},{queue:false, duration:settings.issuesSpeed}).removeClass(settings.issuesSelectedClass).eq(currentIndex).addClass(settings.issuesSelectedClass).fadeTo(settings.issuesTransparencySpeed,1);
        // prev/next buttons now disappears on first/last issue | bugfix from 0.9.51: lower than 1 issue hide the arrows | bugfixed: arrows not showing when jumping from first to last date
        if(howManyDates == 1) {
          cj(settings.prevButton+','+settings.nextButton).fadeOut('fast');
        } else if(howManyDates == 2) {
          if(cj(settings.issuesDiv+' li:first-child').hasClass(settings.issuesSelectedClass)) {
            cj(settings.prevButton).fadeOut('fast');
            cj(settings.nextButton).fadeIn('fast');
          }
          else if(cj(settings.issuesDiv+' li:last-child').hasClass(settings.issuesSelectedClass)) {
            cj(settings.nextButton).fadeOut('fast');
            cj(settings.prevButton).fadeIn('fast');
          }
        } else {
          if( cj(settings.issuesDiv+' li:first-child').hasClass(settings.issuesSelectedClass) ) {
            cj(settings.nextButton).fadeIn('fast');
            cj(settings.prevButton).fadeOut('fast');
          }
          else if( cj(settings.issuesDiv+' li:last-child').hasClass(settings.issuesSelectedClass) ) {
            cj(settings.prevButton).fadeIn('fast');
            cj(settings.nextButton).fadeOut('fast');
          }
          else {
            cj(settings.nextButton+','+settings.prevButton).fadeIn('slow');
          }
        }
        // now moving the dates
        cj(settings.datesDiv+' a').removeClass(settings.datesSelectedClass);
        cj(this).addClass(settings.datesSelectedClass);
        if(settings.orientation == 'horizontal') {
          cj(settings.datesDiv).animate({'marginLeft':defaultPositionDates-(widthDate*currentIndex)},{queue:false, duration:'settings.datesSpeed'});
        } else if(settings.orientation == 'vertical') {
          cj(settings.datesDiv).animate({'marginTop':defaultPositionDates-(heightDate*currentIndex)},{queue:false, duration:'settings.datesSpeed'});
        }
      });

      // default position startAt, added since 0.9.3
      cj(settings.datesDiv+' li').eq(settings.startAt-1).find('a').trigger('click');
    }
  };
  window.timelinr = timelinr;
})(window);
