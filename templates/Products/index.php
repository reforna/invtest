<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\App\Model\Entity\Product> $products
 */
?>

<div class="products index content">
    <h2>Products</h2>

    <!-- search and filter form -->
    <?= $this->Form->create(null, ['type' => 'get', 'class' => 'mb-3 d-flex gap-2']) ?>
        <?= $this->Form->control('search', [
            'label' => false,
            'placeholder' => 'Search by name...',
            'value' => $this->request->getQuery('search'),
            'class' => 'form-control',
        ]) ?>

        <?= $this->Form->control('status', [
            'label' => false,
            'options' => [
                '' => 'All statuses',
                'in stock' => 'In Stock',
                'low stock' => 'Low Stock',
                'out of stock' => 'Out of Stock',
            ],
            'empty' => false,
            'value' => $this->request->getQuery('status'),
            'class' => 'form-select',
        ]) ?>

        <?= $this->Form->button('Filter', ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link('Add Product', ['action' => 'add'], ['class' => 'btn btn-success ms-2']) ?>
    <?= $this->Form->end() ?>

    <!-- table of products -->
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('quantity') ?></th>
                    <th><?= $this->Paginator->sort('price') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('modified', 'Last Updated') ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= h($product->name) ?></td>
                        <td><?= h($product->quantity) ?></td>
                        <td>$<?= number_format($product->price, 2) ?></td>
                        <td><?= ucfirst($product->status) ?></td>
                        <td><?= $product->modified->format('Y-m-d H:i') ?></td>
                        <td class="text-end">
                            <?= $this->Html->link('Edit', ['action' => 'edit', $product->id], ['class' => 'btn btn-sm btn-primary']) ?>
                            <?= $this->Html->link(
                              'Delete',
                              ['action' => 'delete', $product->id],
                              ['class' => 'btn btn-danger btn-sm']
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- pagination -->
    <div class="paginator d-flex justify-content-between align-items-center">
        <div>
            <?= $this->Paginator->prev('« Previous') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('Next »') ?>
        </div>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}')) ?></p>    
    </div>
</div>