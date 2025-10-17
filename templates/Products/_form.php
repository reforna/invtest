<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>
<!-- base form handler, partials are in separate files for add and edit, delete is its own -->
<?= $this->Form->create($product, ['class' => 'w-50']) ?>

<fieldset>
    <legend><?= $product->isNew() ? 'Add Product' : 'Edit Product' ?></legend>

    <?= $this->Form->control('name', ['label' => 'Name']) ?>
    <?= $this->Form->control('quantity', ['label' => 'Quantity']) ?>
    <?= $this->Form->control('price', ['label' => 'Price ($)']) ?>
    <?= $this->Form->control('status', [
        'label' => 'Status',
        'options' => [
            'in stock' => 'In Stock',
            'low stock' => 'Low Stock',
            'out of stock' => 'Out of Stock'
        ]
    ]) ?>
</fieldset>

<div class="mt-3">
    <?= $this->Form->button(__('Save Product'), ['class' => 'btn btn-primary']) ?>
    <?= $this->Html->link('Cancel', ['action' => 'index'], ['class' => 'btn btn-secondary ms-2']) ?>
</div>

<?= $this->Form->end() ?>