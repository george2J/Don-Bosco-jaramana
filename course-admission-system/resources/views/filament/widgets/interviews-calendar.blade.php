<x-filament::widget>
    <x-filament::card>

        <h2 class="text-lg font-bold mb-4">
            Interviews Calendar
        </h2>

        <div
            wire:ignore
            x-data
            x-init="
                const calendar = new FullCalendar.Calendar($el, {
                    initialView: 'timeGridWeek',
                    height: 650,

                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'timeGridDay,timeGridWeek,dayGridMonth'
                    },

                    nowIndicator: true,

                    events: {{ json_encode($events) }},

                    eventDidMount(info) {
                        const status = info.event.extendedProps.status;

                        if (status === 'completed') {
                            info.el.style.backgroundColor = '#22c55e';
                        } else if (status === 'scheduled') {
                            info.el.style.backgroundColor = '#eab308';
                        } else if (status === 'cancelled') {
                            info.el.style.backgroundColor = '#ef4444';
                        }
                    },

                    eventClick(info) {
                        window.location.href = '/admin/interviews/' + info.event.id + '/edit';
                    }
                });

                calendar.render();
            "
            id="calendar"
            class="bg-white rounded-lg"
        ></div>

    </x-filament::card>

    {{-- FullCalendar --}}
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

</x-filament::widget>
