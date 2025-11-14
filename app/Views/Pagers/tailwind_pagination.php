<?php $pager->setSurroundCount(2); ?>

<nav aria-label="Page navigation" class="flex justify-center">
    <ul class="flex items-center -space-x-px text-sm">
        
        <?php if ($pager->hasPrevious()) : ?>
            <li>
                <a href="<?= $pager->getPrevious() ?>" aria-label="<?= lang('Pager.previous') ?>" 
                   class="flex items-center justify-center px-3 h-10 leading-tight text-gray-500 bg-white border border-gray-300 rounded-l-lg hover:bg-blue-50 hover:text-primary-blue transition duration-150">
                    <span class="sr-only"><?= lang('Pager.previous') ?></span>
                    <i class="fas fa-angle-left text-lg"></i>
                </a>
            </li>
        <?php endif ?>

        <?php foreach ($pager->links() as $link) : ?>
            <li>
                <a href="<?= $link['uri'] ?>" 
                   class="flex items-center justify-center px-4 h-10 font-semibold leading-tight border transition duration-150
                          <?= $link['active'] 
                              ? 'text-white bg-primary-blue border-primary-blue shadow-md hover:bg-secondary-blue' 
                              : 'text-gray-600 bg-white border-gray-300 hover:bg-blue-50 hover:text-primary-blue' ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <?php if ($pager->hasNext()) : ?>
            <li>
                <a href="<?= $pager->getNext() ?>" aria-label="<?= lang('Pager.next') ?>" 
                   class="flex items-center justify-center px-3 h-10 leading-tight text-gray-500 bg-white border border-gray-300 rounded-r-lg hover:bg-blue-50 hover:text-primary-blue transition duration-150">
                    <span class="sr-only"><?= lang('Pager.next') ?></span>
                    <i class="fas fa-angle-right text-lg"></i>
                </a>
            </li>
        <?php endif ?>
        
    </ul>
</nav>