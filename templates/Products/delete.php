<div class="products form content">
    <h2>Delete Product</h2>

    <p>
        Are you sure you want to delete the product:
        <strong><?= h($product->name) ?></strong>?
    </p>

    <?= $this->Form->create($product, [
        'url' => ['action' => 'delete', $product->id],
        'method' => 'post'
    ]) ?>
        <?= $this->Form->button(__('Yes, Delete'), ['class' => 'btn btn-danger']) ?>
        <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    <?= $this->Form->end() ?>
</div>