<?php namespace std\fieldControls\datetime\controllers;

class Main extends \Controller
{
    /**
     * @var \ewma\Data\Cell
     */
    private $cell;

    public function __create()
    {
        if ($this->cell = $this->unpackCell()) {
            $this->instance_($this->cell->xpack());
        } else {
            $this->lock();
        }
    }

    public function reload()
    {
        $this->jquery('|')->replace($this->view());
    }

    public function view()
    {
        $v = $this->v('|');

        $value = $this->cell->value();

        $v->assign([
                       'CON44545TENT' => $this->c('\std\ui\datetimeOld~:view|' . $this->_nodeId(), [
//                           'callbacks' => [
//                               'update' => $this->_abs('~app:updateDatetime', [
//                                   'operation' => pack_model($operation)
//                               ])
//                           ],
'datetime' => \Carbon\Carbon::parse($this->cell->value())->toDateTimeString(),
                       ]),

                       'CONTENT' => $this->c('\std\ui button:view', [
                           'path'          => '>xhr:update',
                           'data'          => [
                               'cell' => $this->cell->xpack()
                           ],
                           'class'         => 'button',
                           'content'       => \Carbon\Carbon::parse($this->cell->value())->format('d.m.Y H:i:s'),
                           'contentOnInit' => $value
                       ])
                   ]);

        $this->css(':\js\jquery\ui icons');

        if (!$this->app->html->containerAdded($this->_nodeId())) {
            $this->app->html->addContainer($this->_nodeId(), $this->c('eventsDispatcher:view'));
        }

        return $v;
    }
}
