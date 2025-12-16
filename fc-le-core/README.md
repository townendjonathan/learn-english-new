### Steps to Set Up a React Application

1. **Install VSCode**:
   - Download and install VSCode from the [official website](https://code.visualstudio.com/).

2. **Install Node.js and npm**:
   - Download and install Node.js from the [official website](https://nodejs.org/). npm is included with Node.js.

3. **Install Homebrew**:
   - **Need**: Use the command below in the terminal to install Homebrew. This command will download and run the Homebrew installation script.
     ```bash
     /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
     ```

4. **Install Git**:
   - **Need**: Use the command below to install Git, then configure your Git username and email through the terminal.
     ```bash
     brew install git
     git config --global user.name "Your Name"
     git config --global user.email "your.email@example.com"
     ```

5. **Pull the Repository**:
   - Use Git to clone the repository to your local machine.

6. **Navigate to the root of the theme**:
   - Change into the project directory:
     ```bash
     cd fc-le-core
     ```

7. **Install Node Modules**:
   - Run the following command to install the necessary node modules:
     ```bash
     npm install
     ```

8. **Start the React Application**:
   - Use the following command to start the development server:
     ```bash
     npm run start
     ```
