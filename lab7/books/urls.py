from django.urls import path
from . import views

urlpatterns = [
    path('', views.book_list, name='book_list'),
    # '' =  homepage request, like just clicking the localhost link
    # run this function = views.book_list
    # gave it a name so we can use it in templates
]
