import React, {Component} from 'react'

class Spinner extends Component {

    render() {
        return <div>
            <i className="fa fa-spinner fa-spin"/>{this.props.text}
        </div>
    }
}

export default Spinner;