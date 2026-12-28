class Node {
  constructor(value) {
    this.value = value;
    this.next = null;
  }
}

class LinkedList {
  constructor() {
    this.head = null;
    this.tail = null;
  }

  // Add a new node with the given value to the end of the list.
  append(value) {
    const newNode = new Node(value);

    if (!this.head) {
      this.head = newNode;
      this.tail = newNode;
      return this;
    }

    this.tail.next = newNode;
    this.tail = newNode;
    return this;
  }

  // Add a new node with the given value to the start of the list.
  prepend(value) {
    const newNode = new Node(value);

    if (!this.head) {
      this.head = newNode;
      this.tail = newNode;
      return this;
    }

    newNode.next = this.head;
    this.head = newNode;
    return this;
  }

  // Remove the first node with the given value from the list.
  delete(value) {
    if (!this.head) {
      return false;
    }

    // Deleting the head node
    if (this.head.value === value) {
      this.head = this.head.next;
      if (!this.head) {
        this.tail = null;
      }
      return true;
    }

    let current = this.head;
    while (current.next && current.next.value !== value) {
      current = current.next;
    }

    if (!current.next) {
      return false;
    }

    // Update tail if the deleted node was the last node
    if (current.next === this.tail) {
      this.tail = current;
    }

    current.next = current.next.next;
    return true;
  }

  // Reverse the linked list in-place.
  reverse() {
    if (!this.head || !this.head.next) {
      return this;
    }

    let prev = null;
    let current = this.head;
    this.tail = this.head;

    while (current) {
      const next = current.next;
      current.next = prev;
      prev = current;
      current = next;
    }

    this.head = prev;
    return this;
  }

  // Convert the linked list to an array of values for display purposes.
  toArray() {
    const result = [];
    let current = this.head;

    while (current) {
      result.push(current.value);
      current = current.next;
    }

    return result;
  }
}


const list = new LinkedList();
list.append(10);
list.append(20);
list.append(30);
list.prepend(5);
console.log("After append/prepend:", list.toArray());

list.delete(20);
console.log("After delete(20):", list.toArray());
list.reverse();
console.log("After reverse():", list.toArray()); 
