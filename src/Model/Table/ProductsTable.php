<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\RulesChecker;

class ProductsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('products');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        // automatically populate created/modified
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                    'last_updated' => 'always',
                ],
            ],
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        // name: required, unique, 3–50 chars
        $validator
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'Product name is required')
            ->lengthBetween('name', [3, 50], 'Name must be between 3 and 50 characters.');

        // quantity: integer, 0–1000
        $validator
            ->integer('quantity', 'Quantity must be an integer.')
            ->greaterThanOrEqual('quantity', 0, 'Quantity cannot be negative.')
            ->lessThanOrEqual('quantity', 1000, 'Quantity cannot exceed 1000.');

        // price: decimal, >0, <=10000
        $validator
            ->decimal('price', 2, 'Price must be a valid decimal.')
            ->greaterThan('price', 0, 'Price must be greater than 0.')
            ->lessThanOrEqual('price', 10000, 'Price cannot exceed 10,000.');

        // status: required + in list
        $validator
            ->requirePresence('status', 'create')
            ->inList('status', ['in stock', 'low stock', 'out of stock'], 'Invalid status.');

        // custom validation: price>100 must have quantity>=10
        $validator->add('quantity', 'minQuantityForHighPrice', [
            'rule' => function ($value, $context) {
                $price = $context['data']['price'] ?? null;
                if ($price > 100 && $value < 10) {
                    return false;
                }
                return true;
            },
            'message' => 'Products with price > 100 must have a minimum quantity of 10.'
        ]);

        // custom validation: promo products must have price<50
        $validator->add('price', 'promoPriceLimit', [
            'rule' => function ($value, $context) {
                $name = strtolower($context['data']['name'] ?? '');
                if (str_contains($name, 'promo') && $value >= 50) {
                    return false;
                }
                return true;
            },
            'message' => 'Products with "promo" in the name must have a price below 50.'
        ]);

        return $validator;
    }

    // checking that name is unique at db level
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['name'], 'This product name is already taken.'));

        return $rules;
    }

    // dynamically determine status based on quantity
    public function beforeSave(\Cake\Event\EventInterface $event, \App\Model\Entity\Product $entity, \ArrayObject $options)
    {
        if ($entity->isDirty('quantity')) {
            if ($entity->quantity > 10) {
                $entity->status = 'in stock';
            } elseif ($entity->quantity > 0) {
                $entity->status = 'low stock';
            } else {
                $entity->status = 'out of stock';
            }
        }
    }
}