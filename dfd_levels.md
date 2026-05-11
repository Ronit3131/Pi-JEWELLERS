# Pi Jewellers - Data Flow Diagrams

These diagrams have been structured to match the visual flow of your provided examples, using actors on the left, processes (circles) in the center, and data stores on the right.

## Level 0 (Context Diagram)
Following the style of your first example, centering the entire system.

```mermaid
graph LR
    Admin[Admin]
    System((Pi Jewellers<br>System))
    User[User]
    Gateway[Razorpay]

    Admin -- Manage Products/Orders --> System
    System -- Reports / Stats --> Admin

    User -- Place Order --> System
    System -- Order Details --> User

    Gateway -- Payment Validation --> System
    System -- Send Payment Data --> Gateway
```

---

## Level 1 Diagram (Admin Processes)
Following the style of your second example (System Level 1), showing an entity interacting with major system processes and their respective databases.

```mermaid
graph LR
    A[Admin]

    P1((1.0<br>Manage User))
    P2((2.0<br>Manage Product))
    P3((3.0<br>Manage Order))
    P4((4.0<br>Manage Rates))

    D1[(Users DB)]
    D2[(Products DB)]
    D3[(Orders DB)]
    D4[(Rates DB)]

    %% Manage User
    A -- User info --> P1
    P1 -- User details --> A
    P1 -- User info --> D1
    D1 -- User details --> P1

    %% Manage Product
    A -- Product info --> P2
    P2 -- Product details --> A
    P2 -- Product info --> D2
    D2 -- Product details --> P2

    %% Manage Order
    A -- Order info --> P3
    P3 -- Order details --> A
    P3 -- Order info --> D3
    D3 -- Order details --> P3

    %% Manage Rates
    A -- Rate info --> P4
    P4 -- Rate details --> A
    P4 -- Rate info --> D4
    D4 -- Rate details --> P4
```

---

## Level 1 Diagram (User Processes)
Following the same style, but outlining the primary user operations.

```mermaid
graph LR
    U[User]

    P1((1.1<br>Manage Profile))
    P2((1.2<br>Browse Products))
    P3((1.3<br>Cart/Wishlist))
    P4((1.4<br>Place Order))

    D1[(Users DB)]
    D2[(Products DB)]
    D4[(Orders DB)]

    %% Manage Profile
    U -- Profile info --> P1
    P1 -- Profile details --> U
    P1 -- Profile info --> D1
    D1 -- Profile details --> P1

    %% Browse Products
    U -- Search info --> P2
    P2 -- Product details --> U
    P2 -- Request items --> D2
    D2 -- Return items --> P2

    %% Cart / Wishlist (Uses Orders/Cart DB conceptually)
    U -- Cart info --> P3
    P3 -- Cart details --> U
    P3 -- Save info --> D4
    D4 -- Retrieve info --> P3

    %% Place Order
    U -- Order info --> P4
    P4 -- Order details --> U
    P4 -- Order info --> D4
    D4 -- Order details --> P4
```

---

## Level 2 Diagram (Manage Product CRUD)
Following the style of your last example, showing the deep-dive functionality for a single process (Manage Product).

```mermaid
graph LR
    A[Admin]

    P1((2.1<br>View Data))
    P2((2.2<br>Add Data))
    P3((2.3<br>Update Data))
    P4((2.4<br>Delete Data))

    D[(Product_details)]

    %% View Data
    A -- View data --> P1
    P1 -- Display Data --> A
    P1 -- View data --> D
    D -- Display Data --> P1

    %% Add Data
    A -- Add Data --> P2
    P2 -- Data Added Successfully --> A
    P2 -- Add Data --> D
    D -- Data Added Successfully --> P2

    %% Update Data
    A -- Update Data --> P3
    P3 -- Data Updated --> A
    P3 -- Update Data --> D
    D -- Update Data --> P3

    %% Delete Data
    A -- Delete Data --> P4
    P4 -- Data Deleted --> A
    P4 -- Delete Data --> D
    D -- Data Deleted --> P4
```
