<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">ปฏิทินกิจกรรม</h2>
                    
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            /* Custom FullCalendar overrides if needed */
            .fc-event { cursor: pointer; }
        </style>
    @endpush

    <!-- We inject scripts manually here because we don't have a 'scripts' stack defined in app layout (likely), 
         but we can just put it at the end of content or change layout. 
         Let's assume we can put it here. -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'th', // Thai locale
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                buttonText: {
                    today: 'วันนี้',
                    month: 'เดือน',
                    week: 'สัปดาห์',
                    day: 'วัน',
                    list: 'รายการ'
                },
                events: '{{ route('calendar.events') }}', // AJAX source
                displayEventTime: false, // Hide default time prefix
                eventContent: function(arg) {
                    // Custom render: Title (Time)
                    let time = arg.event.start.toLocaleTimeString('th-TH', { hour: '2-digit', minute: '2-digit', hour12: false });
                    return { 
                        html: `<div class="fc-content overflow-hidden text-ellipsis whitespace-nowrap">
                                <span class="font-bold text-xs">${arg.event.title}</span>
                                <span class="text-xs opacity-75 ml-1">(${time})</span>
                               </div>` 
                    };
                },
                eventClick: function(info) {
                    alert('กิจกรรม: ' + info.event.title + '\nเวลา: ' + info.event.start.toLocaleString('th-TH'));
                }
            });
            calendar.render();
        });
    </script>
</x-app-layout>
