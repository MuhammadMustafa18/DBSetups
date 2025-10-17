import java.sql.*;
import java.util.Scanner; // allows reading input from console

public class BookApp {
    public static void main(String[] args) {
        String url = "jdbc:mysql://localhost:3306/BooksJava"; // this is based on the db we created
        String user = "root"; // default
        String password = ""; // default

        try (Connection conn = DriverManager.getConnection(url, user, password);
        // the driver manager opens connection to db
        // stmt allows running sqls commands directly
        // scanner we imported is for console inputs
                Statement stmt = conn.createStatement();
                Scanner sc = new Scanner(System.in)) {

            // Create table
            String createTableSQL = "CREATE TABLE IF NOT EXISTS books (" +
                    "id INT AUTO_INCREMENT PRIMARY KEY," +
                    "isbn_no VARCHAR(20)," +
                    "title VARCHAR(100)," +
                    "author VARCHAR(100))";
            // why is the syntax diff?
            // +  is for concatenating stings togeather, only for readablity we did diff ones
            stmt.executeUpdate(createTableSQL); // exexute it
            System.out.println("Table 'books' is ready.");

            // basic inputs 
            System.out.print("Enter ISBN: ");
            String isbn = sc.nextLine();
            System.out.print("Enter Title: ");
            String title = sc.nextLine();
            System.out.print("Enter Author: ");
            String author = sc.nextLine();

            // prepared statements is just a variant of what we do in normal inserts
            String insertSQL = "INSERT INTO books (isbn_no, title, author) VALUES (?, ?, ?)";
            try (PreparedStatement pstmt = conn.prepareStatement(insertSQL)) {
                pstmt.setString(1, isbn);
                pstmt.setString(2, title);
                pstmt.setString(3, author);
                pstmt.executeUpdate();
                System.out.println("Book added successfully!");
            }

            ResultSet rs = stmt.executeQuery("SELECT * FROM books"); // returns rows i think
            System.out.println("\nCurrent Books in DB:");
            while (rs.next()) {
                System.out.printf("ID: %d | ISBN: %s | Title: %s | Author: %s%n",
                        rs.getInt("id"),
                        rs.getString("isbn_no"),
                        rs.getString("title"),
                        rs.getString("author"));
            }

        } catch (SQLException e) {
            e.printStackTrace();
        }
    }
}
