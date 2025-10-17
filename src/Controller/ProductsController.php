<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;

class ProductsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
        $this->Products = $this->fetchTable('Products');
    }

    // index to list all products with filters and sort by name
    public function index()
    {
        $query = $this->Products->find()
            ->where(['deleted' => false]);

        // apply filters from query parameters
        $status = $this->request->getQuery('status');
        $search = $this->request->getQuery('search');

        if (!empty($status)) {
            $query->where(['status' => $status]);
        }

        if (!empty($search)) {
            $query->where(function ($exp, $q) use ($search) {
                return $exp->like('name', '%' . trim($search) . '%');
            });
        }

        $products = $this->paginate($query);

        $this->set(compact('products', 'status', 'search'));
    }

    // form to add a new product
    public function add()
    {
        $product = $this->Products->newEmptyEntity();

        if ($this->request->is('post')) {
            $product = $this->Products->patchEntity($product, $this->request->getData());
            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been added.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Unable to add the product. Please check the form and try again.'));
        }

        $statuses = ['in stock', 'low stock', 'out of stock'];
        $this->set(compact('product', 'statuses'));
    }

    // form to edit product
    public function edit($id = null)
    {
        $product = $this->Products->find()
            ->where(['id' => $id, 'deleted' => false])
            ->first();

        if (!$product) {
            throw new NotFoundException(__('Product not found or has been deleted.'));
        }

        if ($this->request->is(['post', 'put', 'patch'])) {
            $this->Products->patchEntity($product, $this->request->getData());
            if ($this->Products->save($product)) {
                $this->Flash->success(__('Product updated successfully.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Unable to update the product. Please try again.'));
        }

        $statuses = ['in stock', 'low stock', 'out of stock'];
        $this->set(compact('product', 'statuses'));
    }

    // delete (soft delete, i.e do not remove product from db, just set deleted flag)
    public function delete($id = null)
    {
        $product = $this->Products->get($id);

        if ($this->request->is(['post', 'put', 'patch'])) {
            $product->deleted = true;

            if ($this->Products->save($product)) {
                $this->Flash->success(__('Product "{0}" was deleted successfully.', $product->name));
            } else {
                $this->Flash->error(__('Unable to delete product "{0}".', $product->name));
            }

            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('product'));
    }
}