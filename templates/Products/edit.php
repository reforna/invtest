<div class="products form content">
    <h2>Edit Product</h2>
    <?= $this->element('Flash/default') ?>
    <?= $this->element('../Products/_form', ['product' => $product]) ?>
</div>