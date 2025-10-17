from django.shortcuts import render

# Create your views here.
from django.shortcuts import render, redirect
from .models import Book 

def book_list(request): # this handles displaying and creating books
    if request.method == 'POST': # if post request
        # read following form data
        isbn = request.POST.get('isbn')
        title = request.POST.get('title')
        author = request.POST.get('author')
        # create a book
        Book.objects.create(isbn_no=isbn, title=title, author=author)
        return redirect('/')   # refresh page after adding
    # if request is not post, it'll be get so do this for get:
    books = Book.objects.all()
    # more on render later
    # request related stuff like who is requesting, method type, session info, etc.
    # 'books/book_list.html' path to the template relative to your app's template folder
    # books is the python data, list of book objects
    return render(request, 'books/book_list.html', {'books': books})