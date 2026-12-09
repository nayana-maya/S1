class Time:
    def __init__(self, h, m, s):
        self.__hour = h
        self.__minute = m
        self.__second = s

    def __add__(self, other):
        total = (self.__hour * 3600 + self.__minute * 60 + self.__second +
                 other.__hour * 3600 + other.__minute * 60 + other.__second)

        h = total // 3600
        m = (total % 3600) // 60
        s = total % 60

        return Time(h, m, s)

    def display(self):
        print(self.__hour, "hours", self.__minute,"minutes", self.__second, "seconds")


# Creating two Time objects
print("Enter first time:")
h1 = int(input("Enter hours:"))
m1 = int(input("Enter minutes:"))
s1 = int(input("Enter seconds:"))
print("\n")
t1 = Time(h1, m1, s1)

print("Enter second time:")
h2 = int(input("Enter hours:"))
m2 = int(input("Enter minutes:"))
s2 = int(input("Enter seconds:"))
print("\n")
t2 = Time(h2, m2, s2)

# Adding two time objects
t3 = t1 + t2

print("First Time:")
t1.display()

print("Second Time:")
t2.display()

print("Sum of Two Times:")
t3.display()
