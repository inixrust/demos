<?php
@session_start();

require_once 'eventmanager.php';

if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle)
    {
        return empty($needle) || strpos($haystack, $needle) === 0;
    }
}

class CartManager {
    public static function getCart() {
        return $_SESSION['cart'] ?? [];
    }

    public static function addToCart($id, $amount) {
        $cart = self::getCart();
        foreach ($cart as $item) {
            if ($item->id === $id) {
                $item->amount += $amount;
                $_SESSION['cart'] = $cart;
                return $cart;
            }
        }
        $event = EventManager::getEvent($id, true);
        if ($event !== null) {
            array_push($cart, new EventInCart($event['id'], $event['title'], $event['date'], $amount));
            $_SESSION['cart'] = $cart;
            return $cart;
        }
    }

    public static function removeFromCart($id) {
        $cart = self::getCart();
        $index = -1;
        for ($i = 0; $i < count($cart); $i++) {
            if (($cart[$i])->id === $id) {
                $index = $i;
                break;
            }
        }
        if ($index !== -1) {
            unset($cart[$index]);
            $cart = array_values($cart);
            $_SESSION['cart'] = $cart;
        }
        return $cart;
    }

    public static function updateCart($id, $amount) {
        if ($amount === 0) {
            return self::removeFromCart($id);
        }
        $cart = self::getCart();
        foreach ($cart as $item) {
            if ($item->id === $id) {
                $item->amount = $amount;
                $_SESSION['cart'] = $cart;
                return $cart;
            }
        }
        return $cart;
    }
}

class EventInCart {
    public $id;
    public $title;
    public $date;
    public $amount;

    function __construct($id, $title, $date, $amount) {
        $this->id = $id;
        $this->title = $title;
        $this->date = $date;
        $this->amount = $amount;
    }
}

?>