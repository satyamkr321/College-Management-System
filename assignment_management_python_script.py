import json
import sys


# Add the record in the json file using python.


    
    
if __name__ == "__main__":    
    action = sys.argv
    
    print(action[1]) # NSB_ID
    print(action[2]) # course_name
    print(action[3]) # semester
    title_list = action[4:] # title
    title = ' '.join(title_list)
    print(str(title))
        
    
    
    
