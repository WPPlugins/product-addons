( function ( $ ) {
	'use strict';
	/*	Initialize data  */
	$.fn.dateTimePicker = function ( options ) {
		const defaults = {
			disabledWeekdays: [], // 0 = Sunday, 6 = Saturday
			disabledDates: [], // 0 = Sunday, 6 = Saturday
			format: 'YYYY-MM-DD',
			minDate: null,
			maxDate: null,
		};

		const settings = { ...defaults, ...options };

		// Helper functions
		function startOfDay( date ) {
			const newDate = new Date( date );
			newDate.setHours( 0, 0, 0, 0 );
			return newDate;
		}

		function endOfDay( date ) {
			const newDate = new Date( date );
			newDate.setHours( 23, 59, 59, 999 );
			return newDate;
		}

		// Process min/max dates
		if ( settings.minDate ) {
			settings.minDate = startOfDay( settings.minDate );
		}
		if ( settings.maxDate ) {
			settings.maxDate = endOfDay( settings.maxDate );
		}

		function isDateDisabled( date ) {
			// Check weekday restrictions
			if ( settings.disabledWeekdays.includes( date.getDay() ) ) {
				return true;
			}
			// Check day restrictions
			if ( settings.disabledDates.includes( date.getDate() ) ) {
				return true;
			}

			// Check min date
			const endOfDayDate = endOfDay( date );
			if ( settings.minDate && endOfDayDate < settings.minDate ) {
				return true;
			}

			// Check max date
			const startOfDayDate = startOfDay( date );
			if ( settings.maxDate && startOfDayDate > settings.maxDate ) {
				return true;
			}

			return false;
		}

		function formatDate( date ) {
			const year = date.getFullYear();
			const month = ( date.getMonth() + 1 ).toString().padStart( 2, '0' );
			const day = date.getDate().toString().padStart( 2, '0' );
			const hour = date.getHours().toString().padStart( 2, '0' );
			const minute = date.getMinutes().toString().padStart( 2, '0' );

			let formattedDate = settings.format;

			const replacements = {
				YYYY: year,
				YY: year.toString().slice( -2 ),
				MM: month,
				M: parseInt( month ),
				DD: day,
				D: parseInt( day ),
				HH: hour,
				H: parseInt( hour ),
				mm: minute,
				m: parseInt( minute ),
			};

			Object.entries( replacements ).forEach( ( [ token, value ] ) => {
				formattedDate = formattedDate.replace( token, value );
			} );

			return formattedDate;
		}

		return this.each( function () {
			const $input = $( this );
			const currentDate = new Date();
			let defDate = new Date();

			if ( settings.defValue ) {
				defDate = new Date( settings.defValue );
			}

			let selectedDate = currentDate;

			// Create picker HTML structure
			// <span class="prad-custom-current-month"></span>
			const $picker = $( '<div>', {
				class: 'prad-custom-date-picker',
			} ).html( `
            <div class="prad-custom-calendar-header">
              <button class="prad-custom-prev-month">&lt;</button>
			  <select class="prad-custom-month-dropdown prad-scrollbar">
			  </select>
			  <select class="prad-custom-year-dropdown prad-scrollbar">
			  </select>
              <button class="prad-custom-next-month">&gt;</button>
            </div>
            <div class="prad-custom-calendar-body">
              <div class="prad-custom-weekdays">
                <span>Sun</span>
                <span>Mon</span>
                <span>Tue</span>
                <span>Wed</span>
                <span>Thu</span>
                <span>Fri</span>
                <span>Sat</span>
              </div>
              <div class="prad-custom-days"></div>
            </div>
          ` );

			$input.after( $picker );
			$input.attr( 'readonly', true );

			function renderCalendar() {
				const $yearSelect = $picker.find(
					'.prad-custom-year-dropdown'
				);
				const currentYear = currentDate.getFullYear();

				$yearSelect.empty();
				for ( let i = currentYear - 10; i <= currentYear + 10; i++ ) {
					const isSelected = currentYear === i ? 'selected' : '';
					$yearSelect.append(
						`<option value="${ i }" ${ isSelected }>${ i }</option>`
					);
				}

				const $monthSelect = $picker.find(
					'.prad-custom-month-dropdown'
				);
				$monthSelect.empty();
				const currentMonth = currentDate.getMonth();
				const monthNames = [
					'January',
					'February',
					'March',
					'April',
					'May',
					'June',
					'July',
					'August',
					'September',
					'October',
					'November',
					'December',
				];
				monthNames.forEach( ( month, index ) => {
					const selected = currentMonth === index ? 'selected' : '';
					$monthSelect.append(
						`<option value="${ index }" ${ selected }>${ month }</option>`
					);
				} );

				const year = currentDate.getFullYear();
				const month = currentDate.getMonth();

				// Update header
				$picker.find( '.prad-custom-current-month' ).text(
					new Date( year, month ).toLocaleString( 'default', {
						month: 'long',
						year: 'numeric',
					} )
				);

				// Clear and populate days
				const $days = $picker.find( '.prad-custom-days' ).empty();
				const firstDay = new Date( year, month, 1 ).getDay();
				const daysInMonth = new Date( year, month + 1, 0 ).getDate();

				// Add empty cells for days before first day of month
				for ( let i = 0; i < firstDay; i++ ) {
					$days.append( '<div></div>' );
				}

				// Add days
				for ( let day = 1; day <= daysInMonth; day++ ) {
					const date = new Date( year, month, day );
					const isDisabled = isDateDisabled( date );
					const isSelected =
						defDate.getFullYear() === date.getFullYear() &&
						defDate.getDate() === date.getDate() &&
						defDate.getMonth() === date.getMonth();

					const $dayElement = $( '<div>', {
						class: `prad-custom-day${
							isDisabled ? ' prad-disabled' : ''
						}${ isSelected ? ' prad-selected' : '' }`,
						text: day,
					} );

					if ( ! isDisabled ) {
						$dayElement.on( 'click', () => {
							selectedDate = new Date( date );
							$days
								.find( '.prad-custom-day' )
								.removeClass( 'prad-selected' );
							$dayElement.addClass( 'prad-selected' );
							const newDate = new Date( selectedDate );

							// Validating the final datetime against min/max
							if (
								( settings.minDate &&
									newDate < settings.minDate ) ||
								( settings.maxDate &&
									newDate > settings.maxDate )
							) {
								return;
							}

							selectedDate = newDate;
							$input
								.val( formatDate( selectedDate ) )
								.trigger( 'change' );

							$input
								.get( 0 )
								.dispatchEvent( new Event( 'change' ) );

							$picker.hide();
						} );
					}

					$days.append( $dayElement );
				}

				// Update navigation buttons
				const firstOfMonth = new Date( year, month, 1 );
				const lastOfMonth = new Date( year, month + 1, 0 );

				// Disable previous month navigation if minDate exists and is earlier
				$picker
					.find( '.prad-custom-prev-month' )
					.prop(
						'disabled',
						settings.minDate &&
							endOfDay( firstOfMonth ) < settings.minDate
					);

				// Disable next month navigation if maxDate exists and is later
				$picker
					.find( '.prad-custom-next-month' )
					.prop(
						'disabled',
						settings.maxDate &&
							startOfDay( lastOfMonth ) > settings.maxDate
					);
			}

			// Event handlers
			$input.on( 'click', () => {
				const inputElement = $( this );
				const rect = inputElement[ 0 ].getBoundingClientRect();
				const inputHeight = $( this ).outerHeight();
				const pickerHeight = $picker.outerHeight();
				const spaceBelow =
					$( window ).height() - ( rect.top + inputHeight );
				const spaceAbove = rect.top;

				let topPosition;

				if ( spaceBelow < pickerHeight && spaceAbove > pickerHeight ) {
					// Not enough space below, but enough space above
					topPosition = rect.top - pickerHeight - 8;
				} else {
					// Default: show below
					topPosition = rect.top + inputHeight + 1;
				}

				// $( '.prad-custom-date-picker' ).not( $picker ).hide();
				// $picker.show();

				if ( $picker.is( ':visible' ) ) {
					$picker.hide();
				} else {
					$( '.prad-custom-date-picker' ).hide(); // Hide other open pickers
					$picker.show();
				}

				// $picker.css( {
				// 	top: topPosition,
				// 	left: rect.left,
				// } );
			} );

			$picker.find( '.prad-custom-prev-month' ).on( 'click', () => {
				currentDate.setMonth( currentDate.getMonth() - 1 );
				renderCalendar();
			} );

			$picker.find( '.prad-custom-next-month' ).on( 'click', () => {
				currentDate.setMonth( currentDate.getMonth() + 1 );
				renderCalendar();
			} );

			$picker
				.find( '.prad-custom-month-dropdown' )
				.on( 'change', function () {
					const selectedMonth = parseInt( $( this ).val(), 10 ); // Get selected month (0-11)
					currentDate.setMonth( selectedMonth );
					renderCalendar();
				} );

			// Handle year selection from dropdown
			$picker
				.find( '.prad-custom-year-dropdown' )
				.on( 'change', function () {
					const selectedYear = parseInt( $( this ).val(), 10 );
					currentDate.setFullYear( selectedYear );
					renderCalendar();
				} );

			// Close pops
			$( document ).on( 'click', ( e ) => {
				const $container = $input.closest(
					'.prad-custom-datetime-picker-container'
				);
				if (
					! $container.is( e.target ) &&
					$container.has( e.target ).length === 0
				) {
					$picker.hide();
				}
			} );

			// Initial render
			renderCalendar();
		} );
	};

	$.fn.timePicker = function () {
		return this.each( function () {
			const $input = $( this );

			const $picker = $( '<div>', {
				class: 'prad-custom-time-field-picker',
			} ).html( `
            <div class="prad-custom-time-picker">
              <select class="prad-hour-select prad-scrollbar"></select>
              :
              <select class="prad-minute-select prad-scrollbar"></select>
            </div>
          ` );

			$input.after( $picker );
			$input.attr( 'readonly', true );

			// Initialize time selects
			const $hourSelect = $picker.find( '.prad-hour-select' );
			const $minuteSelect = $picker.find( '.prad-minute-select' );

			for ( let i = 0; i < 24; i++ ) {
				$hourSelect.append(
					`<option value="${ i.toString().padStart( 2, '0' ) }">${ i
						.toString()
						.padStart( 2, '0' ) }</option>`
				);
			}

			for ( let i = 0; i < 60; i++ ) {
				$minuteSelect.append(
					`<option value="${ i.toString().padStart( 2, '0' ) }">${ i
						.toString()
						.padStart( 2, '0' ) }</option>`
				);
			}

			$picker.find( 'select' ).on( 'change', function () {
				const hours = $hourSelect.val();
				const minutes = $minuteSelect.val();
				const timeString =
					( '0' + hours ).slice( -2 ) +
					':' +
					( '0' + minutes ).slice( -2 );
				$input.val( timeString ).trigger( 'change' );
			} );

			// Event handlers
			$input.on( 'click', () => {
				const inputElement = $( this );
				const rect = inputElement[ 0 ].getBoundingClientRect();
				const inputHeight = $( this ).outerHeight();
				const pickerHeight = $picker.outerHeight();
				const spaceBelow =
					$( window ).height() - ( rect.top + inputHeight );
				const spaceAbove = rect.top;

				let topPosition;

				if ( spaceBelow < pickerHeight && spaceAbove > pickerHeight ) {
					// Not enough space below, but enough space above
					topPosition = rect.top - pickerHeight - 8;
				} else {
					// Default: show below
					topPosition = rect.top + inputHeight + 1;
				}

				// $( '.prad-custom-time-field-picker' ).not( $picker ).hide();
				// $picker.show();
				if ( $picker.is( ':visible' ) ) {
					$picker.hide();
				} else {
					$( '.prad-custom-time-field-picker' ).hide(); // Hide other open pickers
					$picker.show();
				}

				// $picker.css( {
				// 	top: topPosition,
				// 	left: rect.left,
				// } );
			} );

			$( document ).on( 'click', ( e ) => {
				const $container = $input.closest(
					'.prad-custom-datetime-picker-container'
				);
				if (
					! $container.is( e.target ) &&
					$container.has( e.target ).length === 0
				) {
					$picker.hide();
				}
			} );
		} );
	};

	// Wait for DOM to be ready
	$( document ).ready( function () {
		// Initialize all date pickers
		$( '.prad-custom-date-input' ).each( function () {
			const $input = $( this );
			const options = $input.getDateTimeData();
			$input.dateTimePicker( options );
			$input.attr( 'data-initdate', 'yes' );
		} );

		// Picker Added after dom init compatible
		$( document ).on( 'focus', '.prad-custom-date-input', function () {
			const $input = $( this );

			if ( $input.attr( 'data-initdate' ) !== 'yes' ) {
				const options = $input.getDateTimeData();
				$input.siblings( '.prad-custom-date-picker' ).remove();
				$input.dateTimePicker( options );
				$input.attr( 'data-initdate', 'yes' );
			}
		} );

		// Initialize all time pickers
		$( '.prad-custom-time-input' ).each( function () {
			const $input = $( this );
			$input.timePicker();
			$input.attr( 'data-inittime', 'yes' );
		} );

		// Time Picker Added after dom init compatible
		$( document ).on( 'focus', '.prad-custom-time-input', function () {
			const $input = $( this );

			if ( $input.attr( 'data-inittime' ) !== 'yes' ) {
				$input.timePicker();
				$input.attr( 'data-inittime', 'yes' );
			}
		} );
	} );

	$.fn.getDateTimeData = function () {
		const $input = $( this );

		let disabledWeekdays = [];
		let disabledDates = [];
		if ( $input.attr( 'data-disabled-weekdays' ) ) {
			if ( typeof $input.attr( 'data-disabled-weekdays' ) === 'string' ) {
				disabledWeekdays = JSON.parse(
					$input.attr( 'data-disabled-weekdays' )
				);
			} else {
				disabledWeekdays = $input.attr( 'data-disabled-weekdays' );
			}
		}
		if ( $input.attr( 'data-disabled-date' ) ) {
			if ( typeof $input.attr( 'data-disabled-date' ) === 'string' ) {
				disabledDates = JSON.parse(
					$input.attr( 'data-disabled-date' )
				);
			} else {
				disabledDates = $input.attr( 'data-disabled-date' );
			}
		}
		return {
			format: $input.attr( 'data-format' ) || 'YYYY-MM-DD',
			minDate: $input.attr( 'data-min-date' )
				? new Date( $input.attr( 'data-min-date' ) )
				: null,
			maxDate: $input.attr( 'data-max-date' )
				? new Date( $input.attr( 'data-max-date' ) )
				: null,
			disabledWeekdays: disabledWeekdays.map( Number ),
			disabledDates: disabledDates.map( Number ),
			defValue: $input.attr( 'data-defval' )
				? new Date( $input.attr( 'data-defval' ) )
				: null,
		};
	};

	// eslint-disable-next-line no-undef
} )( jQuery );
