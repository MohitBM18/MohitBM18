#include <iostream>
#include <string>
#include <limits>
using namespace std;


class person {
    string name;
    int age;

public:
    person() {
        name = "";
        age = 0;
    }

    person(string n, int a) {
        name = n;
        age = a;
    }

    string get_name() { return name; }
    int get_age() { return age; }
    void show_person() {
        cout << "name: " << name << ", age: " << age << endl;
    }
};

// ---------------- payment ----------------
class payment {
    
public:
	string mode;
    payment() { mode = "cash"; } // default

    void set_mode(string m) { 
        if (m == "cash" || m == "online") mode = m; 
        else mode = "cash"; 
    }
    string get_mode() { return mode; }
};

// ---------------- user ----------------
class user : public person {
    string order;
    string topping;
    int price;
    static int totalorder;

public:
    user() : person() {
        order = "";
        topping = "";
        price = 0;
    }

    user(string n, int a) : person(n, a) {
        order = "";
        topping = "";
        price = 0;
        cout << "welcome to streefoo, " << get_name() << "!" << endl;
    }

    void place_order(int choice) {
        if (choice == 1) { order = "pani puri"; price = 30; }
        else if (choice == 2) { order = "masala puri"; price = 40; }
        else if (choice == 3) { order = "dahi puri"; price = 50; }
        totalorder++;
    }

    void add_topping(int choice) {
        if (choice == 1) { topping = "cheese"; price += 10; }
        else if (choice == 2) { topping = "butter"; price += 15; }
        else if (choice == 3) { topping = "spicy masala"; price += 5; }
        else { topping = "none"; }
    }

    int get_price() { return price; }
    void set_price(int p) { price = p; }

    string get_order() { return order; }
    void set_order(string o) { order = o; }

    string get_topping() { return topping; }
    void set_topping(string t) { topping = t; }

    static void show() {
        cout << "total orders are " << totalorder << endl;
    }
};
int user::totalorder = 0;

// ---------------- loyalty ----------------
class loyalty {
    int points;
public:
    loyalty() { points = 0; }

    void add_points(int amount) {
        points += amount / 10;  // 1 point for every 10 Rs
        cout << "bonus points added, total = " << points << endl;
    }

    void deduct_points(int amount) {
        points -= amount / 20; // deduct some points
        if (points < 0) points = 0;
        cout << "points deducted, total = " << points << endl;
    }

    int get_points() { return points; }
};

// ---------------- delivery ----------------
class delivery : public user, public payment, public loyalty {
    string location;
    int discount;
public:
    delivery() : user(), payment(), loyalty() {
        location = "";
        discount = 0;
    }
    delivery(string n, int a) : user(n, a), payment(), loyalty() {
        location = "";
        discount = 0;
    }

    void set_location(int choice) {
        if (choice == 1) location = "mg road";
        else if (choice == 2) location = "brigade road";
        else if (choice == 3) location = "indiranagar";
        else if (choice == 4) location = "whitefield";
        else location = "unknown";
    }

    string get_location() { return location; }

    void apply_discount() {
        if (get_points() >= 10) {
            discount = 10;
        } else {
            discount = 0;
        }
    }

    void show_final() {
        cout << "\n----- bill summary -----\n";
        cout << "name: " << get_name() << endl;
        cout << "order: " << get_order() << endl;
        cout << "topping: " << get_topping() << endl;
        cout << "price: " << get_price() << endl;
        cout << "loyalty discount: " << discount << endl;
        cout << "total: " << get_price() - discount << endl;
        cout << "delivery location: " << get_location() << endl;
        cout << "loyalty points now: " << get_points() << endl;
        cout << "payment mode: " << mode << endl;  // ? payment mode
        cout << "\nthank you for using streefoo!" << endl;
    }
};

// ---------------- main ----------------
int main() {
    string name;
    int age;
    cout << "enter your name: ";
    getline(cin, name);

    cout << "enter your age: ";
    cin >> age;

    delivery u1(name, age);

    cout << "\nmenu:\n1. pani puri (30)\n2. masala puri (40)\n3. dahi puri (50)\nchoose item: ";
    int choice;
    cin >> choice;
    u1.place_order(choice);

    cout << "\ntoppings:\n1. cheese (+10)\n2. butter (+15)\n3. spicy masala (+5)\n4. none\nchoose topping: ";
    cin >> choice;
    u1.add_topping(choice);

    cout << "\nlocations:\n1. mg road\n2. brigade road\n3. indiranagar\n4. whitefield\nchoose location: ";
    cin >> choice;
    u1.set_location(choice);

    // Loyalty points
    u1.add_points(u1.get_price());
    u1.deduct_points(10);

    // Combine orders?
    char another;
    cout << "\nwant to add another order to combine? (y/n): ";
    cin >> another;

    if (another == 'y' || another == 'Y') {
        delivery u2;
        cout << "choose item: ";
        cin >> choice;
        u2.place_order(choice);
        u1.set_order(u1.get_order() + " & " + u2.get_order());
        u1.set_price(u1.get_price() + u2.get_price());
    }

    string mode;
    cout << "\nenter payment mode (cash/online): "<<endl;
    cin>>mode;
    u1.set_mode(mode);

    // Final bill
    u1.apply_discount();
    u1.show_final();

    return 0;
}

