<?php if (isset($component)) { $__componentOriginal3c131d8dc2d3a8992fb597370b6ff8e5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c131d8dc2d3a8992fb597370b6ff8e5 = $attributes; } ?>
<?php $component = Filament\View\LegacyComponents\WidgetComponent::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::widget'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Filament\View\LegacyComponents\WidgetComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php if (isset($component)) { $__componentOriginal9b945b32438afb742355861768089b04 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9b945b32438afb742355861768089b04 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>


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

                    events: <?php echo e(json_encode($events)); ?>,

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

     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9b945b32438afb742355861768089b04)): ?>
<?php $attributes = $__attributesOriginal9b945b32438afb742355861768089b04; ?>
<?php unset($__attributesOriginal9b945b32438afb742355861768089b04); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9b945b32438afb742355861768089b04)): ?>
<?php $component = $__componentOriginal9b945b32438afb742355861768089b04; ?>
<?php unset($__componentOriginal9b945b32438afb742355861768089b04); ?>
<?php endif; ?>

    
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c131d8dc2d3a8992fb597370b6ff8e5)): ?>
<?php $attributes = $__attributesOriginal3c131d8dc2d3a8992fb597370b6ff8e5; ?>
<?php unset($__attributesOriginal3c131d8dc2d3a8992fb597370b6ff8e5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c131d8dc2d3a8992fb597370b6ff8e5)): ?>
<?php $component = $__componentOriginal3c131d8dc2d3a8992fb597370b6ff8e5; ?>
<?php unset($__componentOriginal3c131d8dc2d3a8992fb597370b6ff8e5); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\DonBoscoCrmProject\resources\views\filament\widgets\interviews-calendar.blade.php ENDPATH**/ ?>