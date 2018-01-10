import React, { Component } from 'react';
import PropTypes from 'react-prop-types';

class ValidationErrors extends Component {

    constructor(props) {
        super(props);
        this.state = {
            visible: true
        };

        this.remove = this.remove.bind(this);
    }

    remove(){
        this.setState({visible: false});
    }

    render(){
        var _this = this;
        if(!this.props.messages){
            return null;
        }
        return  (Object.keys(this.props.messages).length > 0 && this.state.visible &&
            <div className="row validation-errors alert alert-danger" role="alert">
                {/*<button type="button" className="close" onClick={this.remove}>
                    <span>&times;</span>
                </button>*/}
                {Object.keys(this.props.messages).map((key) => {
                    return _this.props.messages[key].map((error, index) => {
                        return <div key={key+"-"+index}>
                            {error}
                        </div>
                    })
                })}
            </div>
        )
    }

}



export default ValidationErrors;