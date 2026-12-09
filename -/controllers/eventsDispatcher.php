<?php namespace std\fieldControls\datetime\controllers;

class EventsDispatcher extends \Controller
{
    public function view()
    {
        pusher($this->_moduleController()->_nodeId())->subscribe();

        $v = $this->v('|');

        $this->widget(':|', [
            '.r'     => [
                'reload' => $this->_p('~xhr:reload')
            ],
            'nodeId' => $this->_nodeId('~')
        ]);

        return $v;
    }
}
