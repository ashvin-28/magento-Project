<?php
namespace Custommodule\Adminemp\Model\Employee;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Magento\Framework\App\RequestInterface;

class FormDataProvider extends AbstractDataProvider
{
    protected $collection;
    protected $loadedData;
    protected $request;

    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        RequestInterface $request,
        \Custommodule\Adminemp\Model\ResourceModel\Employee\CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->request = $request;
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

// public function getData()
// {
//     if (isset($this->loadedData)) {
//         return $this->loadedData;
//     }

//     $id = $this->request->getParam('entity_id');

//     if ($id) {
//         $item = $this->collection->getItemById($id);

//         if ($item) {

//             $data = $item->getData();

//             if ($item->getImage()) {
//                 $data['image'][0]['name'] = basename($item->getImage());
//                 $data['image'][0]['url'] = '/pub/media/' . $item->getImage();
//             }

//             if (!empty($data['skills'])) {
//                 $data['skills'] = explode(',', $data['skills']);
//             }

//             $this->loadedData[$id] = $data;
//         }
//     }

//     return $this->loadedData;
// }
public function getData()
{
    if (isset($this->loadedData)) {
        return $this->loadedData;
    }

    $id = $this->request->getParam('entity_id');

    if ($id) {
        $item = $this->collection->getItemById($id);

        if ($item) {

            $data = $item->getData();

            if (!empty($data['image'])) {

                $fileName = $data['image'];

                $data['image'] = [
                    [
                        'name' => basename($fileName),
                        'url'  => '/media/' . $fileName
                        // 'url' => $this->getMediaUrl() . $fileName
                    ]
                ];
            }

            if (!empty($data['skills'])) {
                $data['skills'] = explode(',', $data['skills']);
            }

            $this->loadedData[$id] = $data;
        }
    } else {
        $this->loadedData = [];
    }

    return $this->loadedData;
}
}