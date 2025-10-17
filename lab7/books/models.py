from django.db import models

# Create your models here.
class Book(models.Model):
    isbn_no = models.CharField(max_length=20)
    title = models.CharField(max_length=100)
    author = models.CharField(max_length=100)

    def __str__(self):
        # how is the object represented as a string?
        # >>> b = Book.objects.get(id=1)
        # >>> print(b)
        # Django Basics
        # without the str method:
        # <Book: Book object (1)>

        return self.title