import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.PreparedStatement;
import java.sql.ResultSet;

import org.mindrot.jbcrypt.BCrypt;

public class AuthenticationFeature {

    private User currentUser;

    private final String URL =
        "jdbc:mysql://localhost:3306/website_db";

    private final String USER = "root";
    private final String PASSWORD = "";

    public AuthenticationFeature() {
        currentUser = null;
    }

    public boolean register(String email, String password) {

        String sql = "INSERT INTO users (email, password) VALUES (?, ?)";

        try (Connection conn = DriverManager.getConnection(URL, USER, PASSWORD);
             PreparedStatement stmt = conn.prepareStatement(sql)) {

            String hashedPassword =
                BCrypt.hashpw(password, BCrypt.gensalt(12));

            stmt.setString(1, email);
            stmt.setString(2, hashedPassword);

            stmt.executeUpdate();

            System.out.println("Account successfully registered.");
            return true;

        } catch (Exception e) {
            System.out.println("Registration failed.");
            return false;
        }
    }

    public boolean login(String email, String password) {

        String sql = "SELECT password FROM users WHERE email = ?";

        try (Connection conn = DriverManager.getConnection(URL, USER, PASSWORD);
             PreparedStatement stmt = conn.prepareStatement(sql)) {

            stmt.setString(1, email);

            try (ResultSet rs = stmt.executeQuery()) {

                if (rs.next()) {

                    String savedPassword = rs.getString("password");

                    if (BCrypt.checkpw(password, savedPassword)) {
                        currentUser = new User(email, password);

                        System.out.println("Login successful!");
                        return true;
                    }
                }
            }

        } catch (Exception e) {
            System.out.println("Login error.");
        }

        System.out.println("Invalid email or password.");
        return false;
    }

    public void logout() {

        if (currentUser != null) {
            System.out.println("User logged out: " + currentUser.email);
            currentUser = null;
        } else {
            System.out.println("No active user session.");
        }
    }

    public boolean isLoggedIn() {
        return currentUser != null;
    }

    private static class User {
        private String email;
        private String password;

        public User(String email, String password) {
            this.email = email;
            this.password = password;
        }
    }
}
