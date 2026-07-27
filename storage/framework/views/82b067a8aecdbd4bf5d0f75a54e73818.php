<?php if (isset($component)) { $__componentOriginalcf7e1d4949dbd350ec830409f7127ebc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcf7e1d4949dbd350ec830409f7127ebc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout.app','data' => ['title' => 'Math2 - Visual Math Division & BGM']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Math2 - Visual Math Division & BGM']); ?>
    <!-- Header Component -->
    <?php if (isset($component)) { $__componentOriginalfd1f218809a441e923395fcbf03e4272 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd1f218809a441e923395fcbf03e4272 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.header','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd1f218809a441e923395fcbf03e4272)): ?>
<?php $attributes = $__attributesOriginalfd1f218809a441e923395fcbf03e4272; ?>
<?php unset($__attributesOriginalfd1f218809a441e923395fcbf03e4272); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd1f218809a441e923395fcbf03e4272)): ?>
<?php $component = $__componentOriginalfd1f218809a441e923395fcbf03e4272; ?>
<?php unset($__componentOriginalfd1f218809a441e923395fcbf03e4272); ?>
<?php endif; ?>

    <!-- Mobile Navigation Tabs Component -->
    <?php if (isset($component)) { $__componentOriginal5afdc6f1d14d73d5a5968a21633df4c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5afdc6f1d14d73d5a5968a21633df4c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.mobile-tabs','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('mobile-tabs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5afdc6f1d14d73d5a5968a21633df4c2)): ?>
<?php $attributes = $__attributesOriginal5afdc6f1d14d73d5a5968a21633df4c2; ?>
<?php unset($__attributesOriginal5afdc6f1d14d73d5a5968a21633df4c2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5afdc6f1d14d73d5a5968a21633df4c2)): ?>
<?php $component = $__componentOriginal5afdc6f1d14d73d5a5968a21633df4c2; ?>
<?php unset($__componentOriginal5afdc6f1d14d73d5a5968a21633df4c2); ?>
<?php endif; ?>

    <!-- Main Viewport Area -->
    <main class="grid grid-cols-1 lg:grid-cols-12 gap-3 sm:gap-6 flex-1 h-full min-h-0 overflow-hidden">
        <!-- Control Panel & Input Component -->
        <?php if (isset($component)) { $__componentOriginal4f82c768dfae9a21cd657d984aeffc10 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f82c768dfae9a21cd657d984aeffc10 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.math.control-panel','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('math.control-panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f82c768dfae9a21cd657d984aeffc10)): ?>
<?php $attributes = $__attributesOriginal4f82c768dfae9a21cd657d984aeffc10; ?>
<?php unset($__attributesOriginal4f82c768dfae9a21cd657d984aeffc10); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f82c768dfae9a21cd657d984aeffc10)): ?>
<?php $component = $__componentOriginal4f82c768dfae9a21cd657d984aeffc10; ?>
<?php unset($__componentOriginal4f82c768dfae9a21cd657d984aeffc10); ?>
<?php endif; ?>

        <!-- Visual Canvas Component -->
        <?php if (isset($component)) { $__componentOriginalc879b974d263050d98959a2d4e0d7907 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc879b974d263050d98959a2d4e0d7907 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.math.visual-canvas','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('math.visual-canvas'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc879b974d263050d98959a2d4e0d7907)): ?>
<?php $attributes = $__attributesOriginalc879b974d263050d98959a2d4e0d7907; ?>
<?php unset($__attributesOriginalc879b974d263050d98959a2d4e0d7907); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc879b974d263050d98959a2d4e0d7907)): ?>
<?php $component = $__componentOriginalc879b974d263050d98959a2d4e0d7907; ?>
<?php unset($__componentOriginalc879b974d263050d98959a2d4e0d7907); ?>
<?php endif; ?>
    </main>

    <!-- Modals & Drawers -->
     <?php $__env->slot('drawers', null, []); ?> 
        <?php if (isset($component)) { $__componentOriginal370cf5cff4cb903275fa5e05d1c7b178 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal370cf5cff4cb903275fa5e05d1c7b178 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal.victory','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal.victory'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal370cf5cff4cb903275fa5e05d1c7b178)): ?>
<?php $attributes = $__attributesOriginal370cf5cff4cb903275fa5e05d1c7b178; ?>
<?php unset($__attributesOriginal370cf5cff4cb903275fa5e05d1c7b178); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal370cf5cff4cb903275fa5e05d1c7b178)): ?>
<?php $component = $__componentOriginal370cf5cff4cb903275fa5e05d1c7b178; ?>
<?php unset($__componentOriginal370cf5cff4cb903275fa5e05d1c7b178); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal3f833740d32ea43aea162483278d462a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3f833740d32ea43aea162483278d462a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.drawer.account','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('drawer.account'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3f833740d32ea43aea162483278d462a)): ?>
<?php $attributes = $__attributesOriginal3f833740d32ea43aea162483278d462a; ?>
<?php unset($__attributesOriginal3f833740d32ea43aea162483278d462a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3f833740d32ea43aea162483278d462a)): ?>
<?php $component = $__componentOriginal3f833740d32ea43aea162483278d462a; ?>
<?php unset($__componentOriginal3f833740d32ea43aea162483278d462a); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal74f5f5993e30df6f7dc620d94c7195d8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal74f5f5993e30df6f7dc620d94c7195d8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.drawer.statistics','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('drawer.statistics'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal74f5f5993e30df6f7dc620d94c7195d8)): ?>
<?php $attributes = $__attributesOriginal74f5f5993e30df6f7dc620d94c7195d8; ?>
<?php unset($__attributesOriginal74f5f5993e30df6f7dc620d94c7195d8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal74f5f5993e30df6f7dc620d94c7195d8)): ?>
<?php $component = $__componentOriginal74f5f5993e30df6f7dc620d94c7195d8; ?>
<?php unset($__componentOriginal74f5f5993e30df6f7dc620d94c7195d8); ?>
<?php endif; ?>
     <?php $__env->endSlot(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcf7e1d4949dbd350ec830409f7127ebc)): ?>
<?php $attributes = $__attributesOriginalcf7e1d4949dbd350ec830409f7127ebc; ?>
<?php unset($__attributesOriginalcf7e1d4949dbd350ec830409f7127ebc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcf7e1d4949dbd350ec830409f7127ebc)): ?>
<?php $component = $__componentOriginalcf7e1d4949dbd350ec830409f7127ebc; ?>
<?php unset($__componentOriginalcf7e1d4949dbd350ec830409f7127ebc); ?>
<?php endif; ?>
<?php /**PATH C:\Users\weixi\scoop\persist\laragon\www\math2\resources\views/math2.blade.php ENDPATH**/ ?>