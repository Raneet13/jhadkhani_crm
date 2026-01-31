<table class="table table-vcenter table-condensed table-bordered">
    <thead>
        <tr>
            <th class="text-center">SlNo.</th>
            <th class="text-center">Date</th>
            <th class="text-center">Buyer Name</th>
            <th class="text-center">Amount</th>
            <th class="text-center">Payment Mood</th>
            <th class="text-center">Remark</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; foreach ($AllbuyerPayment as $buyerPayment): ?>
            <tr>
                <td class="text-center"><?= $i++; ?></td>
                <td><?= date('d-m-y', strtotime($buyerPayment->date)); ?></td>
                <td><?= $buyerPayment->buyer_name; ?></td>
                <td><?= $buyerPayment->amount; ?></td>
                <td><?= $buyerPayment->payment_mood == 1 ? 'Cash' : 'Check'; ?></td>
                <td><?= $buyerPayment->remark; ?></td>
                <td class="text-center">
                    <div class="btn-group">
                        <a href="#modal-center<?= $buyerPayment->id; ?>" uk-toggle title="Edit" class="btn btn-xs btn-default">
                            <i class="fa fa-pencil"></i>
                        </a>
                        <button class="btn btn-xs btn-danger" onclick="deleteRecord('<?= $buyerPayment->id; ?>')">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
