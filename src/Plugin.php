<?php
namespace WCC;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use DI\Container;
use DI\ContainerBuilder;

class Plugin {
    /**
     * @var Container|null
     */
    private $container = null;

    public function init() {
        $this->boot_container();
        $this->register_services();
    }

    private function boot_container() {
        $builder = new ContainerBuilder();
        $this->container = $builder->build();
    }

    private function register_services() {
        $service_classes = array(
            Client\Assets::class,
            Client\FloatingButton::class,
            Client\CartPopup::class,
        );

        if ( is_admin() ) {
            $service_classes[] = Admin\Admin::class;
        }

        foreach ( $service_classes as $class ) {
            if ( ! class_exists( $class ) || ! $this->container instanceof Container ) {
                continue;
            }

            $instance = $this->container->get( $class );

            if ( method_exists( $instance, 'init' ) ) {
                $instance->init();
            }
        }
    }
}
